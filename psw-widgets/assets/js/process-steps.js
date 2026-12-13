/**
 * PSW – Process Steps: sticky scroll reveal.
 * Vanilla JS, no dependencies. Works on the front end, in the Elementor
 * editor preview (re-renders) and with any number of instances per page.
 *
 * State written to the DOM (all styling lives in the CSS):
 *   .psw-steps            is-enhanced | is-pinned | is-complete, --psw-progress (0..1)
 *   .psw-steps__item      is-visible | is-current, --psw-fill (0..1, "line follows scroll")
 *   .psw-steps__media-item is-active
 *   .psw-steps__counter-current  text (01, 02 …)
 */
(function () {
	'use strict';

	var ROOT_SELECTOR = '[data-psw-steps]';
	var HOOK = 'frontend/element_ready/psw-process-steps.default';
	// Height-only viewport changes smaller than this (mobile toolbar) don't re-evaluate the mode.
	var TOOLBAR_TOLERANCE = 120;

	var instances = [];
	var listening = false;
	var ticking = false;
	var resizeTimer = null;
	var lastW = 0;
	var lastH = 0;
	var reduceMotion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

	function viewportHeight() {
		var doc = document.documentElement.clientHeight;
		return doc ? Math.min(window.innerHeight, doc) : window.innerHeight;
	}

	function isEditor() {
		if (document.body && document.body.classList.contains('elementor-editor-active')) return true;
		return !!(window.elementorFrontend && typeof window.elementorFrontend.isEditMode === 'function' && window.elementorFrontend.isEditMode());
	}

	function isConnected(el) {
		return typeof el.isConnected === 'boolean' ? el.isConnected : document.documentElement.contains(el);
	}

	function clamp(value, min, max) {
		return Math.min(Math.max(value, min), max);
	}

	function toArray(list) {
		return Array.prototype.slice.call(list);
	}

	/* ------------------------------------------------------------------
	 * One instance per widget
	 * ---------------------------------------------------------------- */
	function Steps(root) {
		var enter = parseFloat(root.getAttribute('data-psw-enter'));
		var counter = root.querySelector('.psw-steps__counter');

		this.root = root;
		this.sticky = root.querySelector('.psw-steps__sticky');
		this.list = root.querySelector('.psw-steps__list');
		this.items = toArray(root.querySelectorAll('.psw-steps__item'));
		this.media = toArray(root.querySelectorAll('.psw-steps__media-item'));
		this.counter = root.querySelector('.psw-steps__counter-current');
		this.counterPad = !counter || counter.getAttribute('data-psw-pad') !== '0';
		this.total = this.items.length;
		this.setting = root.getAttribute('data-psw-mode') || 'pinned';
		this.enter = isNaN(enter) ? 0.8 : clamp(enter, 0, 1);
		this.scrub = root.classList.contains('psw-steps--scrub');
		this.hasBar = !!root.querySelector('.psw-steps__bar');
		this.mode = null; // 'pinned' | 'reveal' | 'static'
		this.offset = 0;
		this.observer = null;
		this.revealed = -1;
		this.stateKey = '';
		this.mediaIndex = -1;

		if (this.isValid()) {
			root.style.setProperty('--psw-steps', this.total);
			this.setMode(this.pickMode());
			// The mode is decided: drop the space CSS reserved for pinning before JS ran.
			root.classList.add('is-ready');
		}
	}

	Steps.prototype.isValid = function () {
		return !!(this.sticky && this.list && this.total);
	};

	Steps.prototype.readOffset = function () {
		var v = parseFloat(getComputedStyle(this.root).getPropertyValue('--psw-offset'));
		this.offset = isNaN(v) ? 0 : v;
	};

	// Height of everything inside the sticky box (steps, image column, indicator) + its padding.
	Steps.prototype.contentHeight = function () {
		var cs = getComputedStyle(this.sticky);
		var height = parseFloat(cs.paddingTop) + parseFloat(cs.paddingBottom);

		this.root.classList.add('is-measuring'); // makes the pinned-only indicator measurable
		toArray(this.sticky.children).forEach(function (el) {
			var s = getComputedStyle(el);
			if (s.display === 'none') return;
			height += el.offsetHeight + parseFloat(s.marginTop) + parseFloat(s.marginBottom);
		});
		this.root.classList.remove('is-measuring');

		return height;
	};

	// Pin only when everything fits the screen; otherwise content would be clipped.
	Steps.prototype.fitsViewport = function () {
		return this.contentHeight() <= viewportHeight() - this.offset;
	};

	Steps.prototype.pickMode = function () {
		if (this.setting === 'none') return 'static';
		if (reduceMotion && reduceMotion.matches) return 'static';
		if (isEditor() && this.root.getAttribute('data-psw-editor') !== 'yes') return 'static';
		if (this.setting === 'reveal') return 'reveal';
		this.readOffset();
		return this.fitsViewport() ? 'pinned' : 'reveal';
	};

	/* ---- Shared state helpers ---- */

	// The image of the current step, or of the closest earlier step that has one.
	// Besides the active image, its neighbours (preloaded for the next change)
	// and the previous active one (still fading out) stay rendered as .is-near;
	// the rest are display:none, so lazy loading doesn't fetch them yet.
	Steps.prototype.setMedia = function (current) {
		if (!this.media.length) return;
		var active = 0;
		this.media.forEach(function (figure, i) {
			if (parseInt(figure.getAttribute('data-psw-index'), 10) <= current) active = i;
		});
		if (active === this.mediaIndex) return;

		var previous = this.mediaIndex;
		this.mediaIndex = active;
		this.media.forEach(function (figure, i) {
			figure.classList.toggle('is-active', i === active);
			figure.classList.toggle('is-near', i !== active && (Math.abs(i - active) === 1 || i === previous));
		});
	};

	Steps.prototype.setCurrent = function (current, complete, progress) {
		this.items.forEach(function (item, i) {
			item.classList.toggle('is-current', i === current);
		});
		this.root.classList.toggle('is-complete', !!complete);
		this.root.style.setProperty('--psw-progress', progress.toFixed(4));

		if (this.counter) {
			var n = Math.max(current + 1, 1);
			this.counter.textContent = this.counterPad && n < 10 ? '0' + n : String(n);
		}

		this.setMedia(current);
	};

	Steps.prototype.setVisible = function (count) {
		this.items.forEach(function (item, i) {
			item.classList.toggle('is-visible', i < count);
		});
	};

	/* ---- Pinned mode: progress through the tall wrapper drives everything ---- */
	Steps.prototype.update = function () {
		if (this.mode !== 'pinned') return;

		var rect = this.root.getBoundingClientRect();
		var total = this.total;
		var count = 0;
		var progress = 0;

		if (rect.top <= viewportHeight() * this.enter) {
			var scrollable = this.root.offsetHeight - this.sticky.offsetHeight;
			progress = scrollable > 0 ? clamp((this.offset - rect.top) / scrollable, 0, 1) : 1;
			// progress 0 -> step 1 (shown on enter), then one step per 1/total;
			// the last slice is a short hold with all steps visible before unpinning.
			count = Math.min(1 + Math.floor(progress * total), total);
		}

		var complete = count === total && progress >= 0.999;
		var key = count + '|' + complete + '|' + (this.scrub || this.hasBar ? progress.toFixed(3) : '');
		if (key === this.stateKey) return; // nothing changed since the last frame
		this.stateKey = key;

		this.setVisible(count);

		if (this.scrub) {
			// Each step's line fills during its own slice of the scroll.
			this.items.forEach(function (item, i) {
				item.style.setProperty('--psw-fill', clamp(progress * total - i, 0, 1).toFixed(3));
			});
		}

		this.setCurrent(count - 1, complete, progress);
	};

	/* ---- Reveal mode: no pinning, each step reveals once when it enters view ---- */
	Steps.prototype.observe = function () {
		var self = this;

		if (!('IntersectionObserver' in window)) {
			this.setVisible(this.total);
			this.setCurrent(this.total - 1, true, 1);
			return;
		}

		this.observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-visible');
				self.revealed = Math.max(self.revealed, self.items.indexOf(entry.target));
				if (self.observer) self.observer.unobserve(entry.target);
			});

			var shown = self.items.filter(function (item) {
				return item.classList.contains('is-visible');
			}).length;
			self.setCurrent(self.revealed, shown === self.total, shown / self.total);
		}, { rootMargin: '0px 0px -12% 0px' });

		this.items.forEach(function (item) {
			self.observer.observe(item);
		});
	};

	Steps.prototype.teardown = function () {
		this.root.classList.remove('is-pinned', 'is-complete');
		this.items.forEach(function (item) {
			item.style.removeProperty('--psw-fill');
		});
		if (this.observer) {
			this.observer.disconnect();
			this.observer = null;
		}
		this.revealed = -1;
		this.stateKey = '';
	};

	Steps.prototype.setMode = function (next) {
		if (next === this.mode) {
			if (this.mode === 'pinned') this.update();
			return;
		}

		this.teardown();
		this.mode = next;

		if (next === 'static') {
			this.root.classList.remove('is-enhanced');
			this.setVisible(this.total);
			this.setCurrent(-1, true, 1);
			return;
		}

		this.root.classList.add('is-enhanced');

		if (next === 'pinned') {
			this.root.classList.add('is-pinned');
			this.update();
		} else {
			this.setVisible(0);
			this.setCurrent(-1, false, 0);
			this.observe();
		}
	};

	Steps.prototype.refresh = function () {
		this.setMode(this.pickMode());
	};

	Steps.prototype.destroy = function () {
		this.teardown();
		this.root.classList.remove('is-enhanced');
		this.setVisible(this.total);
		delete this.root.__pswSteps;
	};

	/* ------------------------------------------------------------------
	 * Shared listeners (one set for all instances)
	 * ---------------------------------------------------------------- */

	// Drop instances whose markup was removed (editor re-render).
	function prune() {
		instances = instances.filter(function (inst) {
			if (isConnected(inst.root)) return true;
			inst.destroy();
			return false;
		});
	}

	function forEachInstance(method) {
		prune();
		instances.forEach(function (inst) {
			inst[method]();
		});
	}

	function onFrame() {
		ticking = false;
		forEachInstance('update');
	}

	function onScroll() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(onFrame);
		}
	}

	function onResize() {
		onScroll();
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(function () {
			var w = window.innerWidth;
			var h = viewportHeight();
			if (w === lastW && Math.abs(h - lastH) < TOOLBAR_TOLERANCE) return;
			lastW = w;
			lastH = h;
			forEachInstance('refresh');
		}, 150);
	}

	function refreshAll() {
		forEachInstance('refresh');
	}

	function listen() {
		if (listening) return;
		listening = true;
		lastW = window.innerWidth;
		lastH = viewportHeight();

		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onResize);
		window.addEventListener('orientationchange', onResize);
		// Lazy images and web fonts can change heights; re-check the fit once everything has loaded.
		window.addEventListener('load', refreshAll);

		if (reduceMotion) {
			if (reduceMotion.addEventListener) reduceMotion.addEventListener('change', refreshAll);
			else if (reduceMotion.addListener) reduceMotion.addListener(refreshAll); // old Safari
		}

		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(refreshAll);
		}
	}

	/* ------------------------------------------------------------------
	 * Init
	 * ---------------------------------------------------------------- */
	function initRoot(root) {
		if (!root || root.__pswSteps) return;

		var inst = new Steps(root);
		if (!inst.isValid()) return;

		root.__pswSteps = inst;
		prune();
		instances.push(inst);
		listen();
	}

	function initWithin(scope) {
		if (!scope) return;
		if (scope.matches && scope.matches(ROOT_SELECTOR)) {
			initRoot(scope);
			return;
		}
		toArray(scope.querySelectorAll(ROOT_SELECTOR)).forEach(initRoot);
	}

	// Elementor front end + editor preview (fires on every re-render).
	var hooked = false;
	function hookElementor() {
		if (hooked || !window.elementorFrontend || !window.elementorFrontend.hooks) return;
		hooked = true;
		window.elementorFrontend.hooks.addAction(HOOK, function ($scope) {
			initWithin($scope && $scope[0] ? $scope[0] : null);
		});
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		hookElementor();
	}
	// Elementor fires this as a jQuery event; jQuery is only used to listen, never as a dependency.
	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', hookElementor);
	}

	// Fallback: anything already on the page (late script load, cached markup).
	function initAll() {
		initWithin(document);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
