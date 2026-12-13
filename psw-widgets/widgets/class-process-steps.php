<?php
/**
 * Process Steps widget.
 *
 * @package PSW_Widgets
 */

namespace PSW_Widgets\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Numbered process steps with a sticky, scroll-driven reveal.
 */
class Process_Steps extends Widget_Base {

	/* ---------------------------------------------------------------------
	 * Widget meta. Hard-coded values only: Elementor calls these while the
	 * editor loads, before any settings exist.
	 * ------------------------------------------------------------------ */

	public function get_name() {
		return 'psw-process-steps';
	}

	public function get_title() {
		return esc_html__( 'Process Steps', 'psw-widgets' );
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public function get_categories() {
		return array( 'psw-widgets' );
	}

	public function get_keywords() {
		return array( 'process', 'steps', 'timeline', 'workflow', 'sticky', 'scroll', 'reveal' );
	}

	public function get_style_depends() {
		return array( 'psw-process-steps' );
	}

	public function get_script_depends() {
		return array( 'psw-process-steps' );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	/* ---------------------------------------------------------------------
	 * Controls
	 * ------------------------------------------------------------------ */

	protected function register_controls() {
		$this->register_content_steps();
		$this->register_content_display();
		$this->register_content_media();
		$this->register_content_animation();
		$this->register_content_effects();

		$this->register_style_layout();
		$this->register_style_item();
		$this->register_style_line();
		$this->register_style_number();
		$this->register_style_title();
		$this->register_style_text();
		$this->register_style_arrow();
		$this->register_style_media();
		$this->register_style_indicator();
		$this->register_style_animation();
	}

	/**
	 * Start / Center / End alignment options (logical, RTL-safe).
	 *
	 * @param bool $justify Include "justify".
	 * @return array
	 */
	private function get_align_options( $justify = false ) {
		$options = array(
			'start'  => array(
				'title' => esc_html__( 'Start', 'psw-widgets' ),
				'icon'  => is_rtl() ? 'eicon-text-align-right' : 'eicon-text-align-left',
			),
			'center' => array(
				'title' => esc_html__( 'Center', 'psw-widgets' ),
				'icon'  => 'eicon-text-align-center',
			),
			'end'    => array(
				'title' => esc_html__( 'End', 'psw-widgets' ),
				'icon'  => is_rtl() ? 'eicon-text-align-left' : 'eicon-text-align-right',
			),
		);

		if ( $justify ) {
			$options['justify'] = array(
				'title' => esc_html__( 'Justified', 'psw-widgets' ),
				'icon'  => 'eicon-text-align-justify',
			);
		}

		return $options;
	}

	/**
	 * Time slider units / ranges (s and ms).
	 *
	 * @return array
	 */
	private function get_time_range() {
		return array(
			's'  => array(
				'min'  => 0,
				'max'  => 3,
				'step' => 0.05,
			),
			'ms' => array(
				'min'  => 0,
				'max'  => 3000,
				'step' => 50,
			),
		);
	}

	/**
	 * Show / Hide switcher arguments.
	 *
	 * @param string $label   Label.
	 * @param string $default Default value ('yes' or '').
	 * @param array  $extra   Extra arguments.
	 * @return array
	 */
	private function switcher( $label, $default = 'yes', $extra = array() ) {
		return array_merge(
			array(
				'label'        => $label,
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'psw-widgets' ),
				'label_off'    => esc_html__( 'Hide', 'psw-widgets' ),
				'return_value' => 'yes',
				'default'      => $default,
			),
			$extra
		);
	}

	/**
	 * On / Off switcher arguments.
	 *
	 * @param string $label   Label.
	 * @param string $default Default value ('yes' or '').
	 * @param array  $extra   Extra arguments.
	 * @return array
	 */
	private function toggle( $label, $default = '', $extra = array() ) {
		return array_merge(
			array(
				'label'        => $label,
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'psw-widgets' ),
				'label_off'    => esc_html__( 'Off', 'psw-widgets' ),
				'return_value' => 'yes',
				'default'      => $default,
			),
			$extra
		);
	}

	/**
	 * Content: Steps repeater.
	 */
	private function register_content_steps() {
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'step_number',
			array(
				'label'       => esc_html__( 'Custom Number', 'psw-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Auto', 'psw-widgets' ),
				'description' => esc_html__( 'Leave empty to number steps automatically.', 'psw-widgets' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_title',
			array(
				'label'       => esc_html__( 'Title', 'psw-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Step title', 'psw-widgets' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_text',
			array(
				'label'   => esc_html__( 'Description', 'psw-widgets' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Short description of this step.', 'psw-widgets' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_link',
			array(
				'label'       => esc_html__( 'Link', 'psw-widgets' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'psw-widgets' ),
				'description' => esc_html__( 'Optional. Makes the whole step clickable.', 'psw-widgets' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_image',
			array(
				'label'       => esc_html__( 'Image', 'psw-widgets' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => array( 'url' => Utils::get_placeholder_image_src() ),
				'description' => esc_html__( 'Shown when "Media" is turned on.', 'psw-widgets' ),
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'step_image_alt',
			array(
				'label'       => esc_html__( 'Image Alt Text', 'psw-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Defaults to the image alt, then the step title', 'psw-widgets' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$placeholder = array( 'url' => Utils::get_placeholder_image_src() );

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'psw-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ step_title }}}',
				'default'     => array(
					array(
						'step_title' => esc_html__( 'Discover', 'psw-widgets' ),
						'step_text'  => esc_html__( 'Discuss goals, site, budget and expectations.', 'psw-widgets' ),
						'step_image' => $placeholder,
					),
					array(
						'step_title' => esc_html__( 'Define', 'psw-widgets' ),
						'step_text'  => esc_html__( 'Agree scope, design direction and deliverables.', 'psw-widgets' ),
						'step_image' => $placeholder,
					),
					array(
						'step_title' => esc_html__( 'Develop', 'psw-widgets' ),
						'step_text'  => esc_html__( 'Refine layouts, materials and visual concepts.', 'psw-widgets' ),
						'step_image' => $placeholder,
					),
					array(
						'step_title' => esc_html__( 'Deliver', 'psw-widgets' ),
						'step_text'  => esc_html__( 'Issue agreed design package; confirm next steps.', 'psw-widgets' ),
						'step_image' => $placeholder,
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: which parts are shown + tags/format + link arrow.
	 */
	private function register_content_display() {
		$this->start_controls_section(
			'section_display',
			array(
				'label' => esc_html__( 'Elements', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control( 'show_line', $this->switcher( esc_html__( 'Top Line', 'psw-widgets' ) ) );

		$this->add_control(
			'heading_number',
			array(
				'label'     => esc_html__( 'Number', 'psw-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control( 'show_number', $this->switcher( esc_html__( 'Show Number', 'psw-widgets' ) ) );

		$this->add_control(
			'number_format',
			array(
				'label'     => esc_html__( 'Auto Number Format', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'padded',
				'options'   => array(
					'padded' => esc_html__( 'Leading zero (01, 02)', 'psw-widgets' ),
					'plain'  => esc_html__( 'Plain (1, 2)', 'psw-widgets' ),
				),
				'description' => esc_html__( 'Also used by the progress counter.', 'psw-widgets' ),
			)
		);

		$this->add_control(
			'heading_title',
			array(
				'label'     => esc_html__( 'Title', 'psw-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control( 'show_title', $this->switcher( esc_html__( 'Show Title', 'psw-widgets' ) ) );

		$this->add_control(
			'title_tag',
			array(
				'label'     => esc_html__( 'Title HTML Tag', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				),
				'condition' => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_control(
			'heading_text',
			array(
				'label'     => esc_html__( 'Description', 'psw-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control( 'show_text', $this->switcher( esc_html__( 'Show Description', 'psw-widgets' ) ) );

		$this->add_control(
			'heading_link',
			array(
				'label'       => esc_html__( 'Link Arrow', 'psw-widgets' ),
				'type'        => Controls_Manager::HEADING,
				'separator'   => 'before',
				'description' => esc_html__( 'Shown after the title of steps that have a link.', 'psw-widgets' ),
			)
		);

		$this->add_control(
			'link_icon',
			array(
				'label'       => esc_html__( 'Icon', 'psw-widgets' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				),
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'arrow_visibility',
			array(
				'label'   => esc_html__( 'Show Arrow', 'psw-widgets' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => array(
					'hover'  => esc_html__( 'On hover', 'psw-widgets' ),
					'always' => esc_html__( 'Always', 'psw-widgets' ),
				),
				'description' => esc_html__( 'Touch screens always show it.', 'psw-widgets' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: one image per step, switching as the steps advance.
	 */
	private function register_content_media() {
		$this->start_controls_section(
			'section_media',
			array(
				'label' => esc_html__( 'Media', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_media',
			$this->toggle(
				esc_html__( 'Image per Step', 'psw-widgets' ),
				'',
				array(
					'description' => esc_html__( 'Adds an image column that changes to the current step\'s image. Set each image in the Steps list.', 'psw-widgets' ),
					'render_type' => 'template',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'      => 'media_image',
				'default'   => 'large',
				'condition' => array( 'show_media' => 'yes' ),
			)
		);

		$this->add_control(
			'media_position',
			array(
				'label'     => esc_html__( 'Image Position', 'psw-widgets' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'start' => array(
						'title' => esc_html__( 'Start', 'psw-widgets' ),
						'icon'  => is_rtl() ? 'eicon-h-align-right' : 'eicon-h-align-left',
					),
					'end'   => array(
						'title' => esc_html__( 'End', 'psw-widgets' ),
						'icon'  => is_rtl() ? 'eicon-h-align-left' : 'eicon-h-align-right',
					),
				),
				'default'   => 'start',
				'toggle'    => false,
				'description' => esc_html__( 'On mobile the image always sits above the steps.', 'psw-widgets' ),
				'condition' => array( 'show_media' => 'yes' ),
			)
		);

		$this->add_control(
			'media_effect',
			array(
				'label'     => esc_html__( 'Image Transition', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'fade',
				'options'   => array(
					'fade' => esc_html__( 'Crossfade', 'psw-widgets' ),
					'zoom' => esc_html__( 'Crossfade + zoom', 'psw-widgets' ),
				),
				'condition' => array( 'show_media' => 'yes' ),
			)
		);

		$this->add_control(
			'media_eager',
			$this->toggle(
				esc_html__( 'Load First Image Immediately', 'psw-widgets' ),
				'',
				array(
					'description' => esc_html__( 'Turn on when this widget is at the top of the page: the first image loads eagerly with high priority (better LCP). Other images always load lazily.', 'psw-widgets' ),
					'condition'   => array( 'show_media' => 'yes' ),
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: scroll animation behaviour + progress indicator.
	 */
	private function register_content_animation() {
		$this->start_controls_section(
			'section_animation',
			array(
				'label' => esc_html__( 'Scroll Animation', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'animation_mode',
			array(
				'label'       => esc_html__( 'Mode', 'psw-widgets' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'pinned',
				'options'     => array(
					'pinned' => esc_html__( 'Pinned (sticky scroll reveal)', 'psw-widgets' ),
					'reveal' => esc_html__( 'Reveal on scroll', 'psw-widgets' ),
					'none'   => esc_html__( 'None', 'psw-widgets' ),
				),
				'description' => esc_html__( 'Pinned keeps the section on screen and reveals one step per scroll distance. If the steps do not fit the screen height it falls back to "Reveal on scroll" automatically.', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'step_scroll',
			array(
				'label'          => esc_html__( 'Scroll Distance per Step', 'psw-widgets' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => array( 'vh', 'px' ),
				'range'          => array(
					'vh' => array(
						'min' => 10,
						'max' => 150,
					),
					'px' => array(
						'min' => 50,
						'max' => 1500,
					),
				),
				'default'        => array(
					'unit' => 'vh',
					'size' => 55,
				),
				'mobile_default' => array(
					'unit' => 'vh',
					'size' => 40,
				),
				'description'    => esc_html__( 'Higher = slower reveal.', 'psw-widgets' ),
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps' => '--psw-step-scroll: {{SIZE}}{{UNIT}};',
				),
				'render_type'    => 'template',
				'condition'      => array( 'animation_mode' => 'pinned' ),
			)
		);

		$this->add_responsive_control(
			'header_offset',
			array(
				'label'       => esc_html__( 'Sticky Header Offset', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'description' => esc_html__( 'Height of a fixed/sticky site header, so the pinned area starts below it.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-offset: {{SIZE}}px;',
				),
				'render_type' => 'template',
				'condition'   => array( 'animation_mode' => 'pinned' ),
			)
		);

		$this->add_control(
			'enter_point',
			array(
				'label'       => esc_html__( 'Start Point', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'     => array(
					'unit' => '%',
					'size' => 80,
				),
				'description' => esc_html__( 'The first step appears when the top of the widget reaches this point of the screen (from the top).', 'psw-widgets' ),
				'condition'   => array( 'animation_mode' => 'pinned' ),
			)
		);

		$this->add_control(
			'progress_indicator',
			array(
				'label'       => esc_html__( 'Progress Indicator', 'psw-widgets' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'none',
				'options'     => array(
					'none'    => esc_html__( 'None', 'psw-widgets' ),
					'counter' => esc_html__( 'Counter (02 / 04)', 'psw-widgets' ),
					'bar'     => esc_html__( 'Progress bar', 'psw-widgets' ),
					'both'    => esc_html__( 'Counter + bar', 'psw-widgets' ),
				),
				'description' => esc_html__( 'Visible while the section is pinned.', 'psw-widgets' ),
				'separator'   => 'before',
				'render_type' => 'template',
				'condition'   => array( 'animation_mode' => 'pinned' ),
			)
		);

		$this->add_control(
			'indicator_position',
			array(
				'label'     => esc_html__( 'Indicator Position', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'top',
				'options'   => array(
					'top'    => esc_html__( 'Above the steps', 'psw-widgets' ),
					'bottom' => esc_html__( 'Below the steps', 'psw-widgets' ),
				),
				'condition' => array(
					'animation_mode'      => 'pinned',
					'progress_indicator!' => 'none',
				),
			)
		);

		$this->add_control(
			'animate_in_editor',
			array(
				'label'        => esc_html__( 'Animate in Editor', 'psw-widgets' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'psw-widgets' ),
				'label_off'    => esc_html__( 'No', 'psw-widgets' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Turn off to keep all steps visible while editing.', 'psw-widgets' ),
				'separator'    => 'before',
				'condition'    => array( 'animation_mode!' => 'none' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: optional effects (all off by default).
	 */
	private function register_content_effects() {
		$this->start_controls_section(
			'section_effects',
			array(
				'label' => esc_html__( 'Effects', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'line_scrub',
			$this->toggle(
				esc_html__( 'Line Follows Scroll', 'psw-widgets' ),
				'',
				array(
					'description' => esc_html__( 'The current step\'s line fills continuously as you scroll, instead of all at once.', 'psw-widgets' ),
					'condition'   => array(
						'animation_mode' => 'pinned',
						'show_line'      => 'yes',
					),
				)
			)
		);

		$this->add_control(
			'focus_current',
			$this->toggle(
				esc_html__( 'Highlight Current Step', 'psw-widgets' ),
				'',
				array(
					'description' => esc_html__( 'Earlier steps fade back while a new one is revealed; all return to full strength at the end.', 'psw-widgets' ),
					'condition'   => array( 'animation_mode!' => 'none' ),
				)
			)
		);

		$this->add_control(
			'title_reveal',
			array(
				'label'     => esc_html__( 'Title Reveal', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'fade',
				'options'   => array(
					'fade' => esc_html__( 'Fade up', 'psw-widgets' ),
					'mask' => esc_html__( 'Slide up from a mask', 'psw-widgets' ),
				),
				'condition' => array( 'animation_mode!' => 'none' ),
			)
		);

		$this->add_control(
			'hover_effect',
			$this->toggle(
				esc_html__( 'Line Fill on Hover', 'psw-widgets' ),
				'',
				array(
					'description' => esc_html__( 'An accent line sweeps across the top of a step on hover and keyboard focus.', 'psw-widgets' ),
					'condition'   => array( 'show_line' => 'yes' ),
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Layout / Box.
	 */
	private function register_style_layout() {
		$this->start_controls_section(
			'section_style_layout',
			array(
				'label' => esc_html__( 'Layout / Box', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$column_options = array(
			'1' => '1',
			'2' => '2',
			'3' => '3',
			'4' => '4',
			'5' => '5',
			'6' => '6',
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'psw-widgets' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => $column_options,
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps__list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
				'render_type'    => 'template',
				'condition'      => array( 'show_media!' => 'yes' ),
			)
		);

		// Separate control so the image layout gets its own sensible defaults (1 column).
		$this->add_responsive_control(
			'media_columns',
			array(
				'label'          => esc_html__( 'Columns', 'psw-widgets' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '1',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'options'        => $column_options,
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps__list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
				'render_type'    => 'template',
				'condition'      => array( 'show_media' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'item_layout',
			array(
				'label'                => esc_html__( 'Step Layout', 'psw-widgets' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'auto',
				'mobile_default'       => 'inline',
				'options'              => array(
					'auto'    => esc_html__( 'Auto (inline when images are on)', 'psw-widgets' ),
					'stacked' => esc_html__( 'Stacked (number above)', 'psw-widgets' ),
					'inline'  => esc_html__( 'Inline (number beside)', 'psw-widgets' ),
				),
				'description'          => esc_html__( 'Auto keeps the number above the title, and moves it beside the title when "Image per Step" is on, so the single text column fits the pinned screen.', 'psw-widgets' ),
				// "auto" prints nothing: the stylesheet decides (stacked, or inline inside .psw-steps--has-media).
				'selectors_dictionary' => array(
					'auto'    => '',
					'stacked' =>'--psw-item-cols: minmax(0, 1fr); --psw-num-row: auto; --psw-content-col: auto; --psw-num-margin: 0 0 clamp(10px, 1.2vw, 16px); --psw-item-align: stretch;',
					'inline'  => '--psw-item-cols: var(--psw-num-width, 44px) minmax(0, 1fr); --psw-num-row: 1 / span 2; --psw-content-col: 2; --psw-num-margin: 0; --psw-item-align: baseline;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .psw-steps__item' => '{{VALUE}}',
				),
				'render_type'          => 'template',
			)
		);

		$this->add_responsive_control(
			'number_col_width',
			array(
				'label'       => esc_html__( 'Number Column Width', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem' ),
				'range'       => array(
					'px' => array(
						'min' => 16,
						'max' => 200,
					),
				),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-num-width: {{SIZE}}{{UNIT}};',
				),
				'description' => esc_html__( 'Used by the "Inline" step layout. Default 44px.', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'number_col_gap',
			array(
				'label'       => esc_html__( 'Number Spacing', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-item-col-gap: {{SIZE}}{{UNIT}};',
				),
				'description' => esc_html__( 'Space between number and text in the "Inline" layout. Default 12px.', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'content_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 2000,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
					'vw' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1240,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-content-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_align',
			array(
				'label'                => esc_html__( 'Content Position', 'psw-widgets' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'start'  => array(
						'title' => esc_html__( 'Start', 'psw-widgets' ),
						'icon'  => is_rtl() ? 'eicon-h-align-right' : 'eicon-h-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'psw-widgets' ),
						'icon'  => 'eicon-h-align-center',
					),
					'end'    => array(
						'title' => esc_html__( 'End', 'psw-widgets' ),
						'icon'  => is_rtl() ? 'eicon-h-align-left' : 'eicon-h-align-right',
					),
				),
				'default'              => 'center',
				'selectors_dictionary' => array(
					'start'  => 'margin-inline: 0 auto;',
					'center' => 'margin-inline: auto;',
					'end'    => 'margin-inline: auto 0;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .psw-steps__list, {{WRAPPER}} .psw-steps__meta, {{WRAPPER}} .psw-steps__layout' => '{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'vertical_align',
			array(
				'label'                => esc_html__( 'Vertical Position (Pinned)', 'psw-widgets' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'top'    => array(
						'title' => esc_html__( 'Top', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-top',
					),
					'middle' => array(
						'title' => esc_html__( 'Middle', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'bottom' => array(
						'title' => esc_html__( 'Bottom', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'default'              => 'middle',
				'selectors_dictionary' => array(
					'top'    => 'flex-start',
					'middle' => 'center',
					'bottom' => 'flex-end',
				),
				'selectors'            => array(
					'{{WRAPPER}} .psw-steps' => '--psw-v-align: {{VALUE}};',
				),
				'condition'            => array( 'animation_mode' => 'pinned' ),
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'       => esc_html__( 'Column Gap', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem', 'vw' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__list' => 'column-gap: {{SIZE}}{{UNIT}};',
				),
				'separator'   => 'before',
				'description' => esc_html__( 'Empty = design default (fluid 14–18px, tablet 24px).', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'       => esc_html__( 'Row Gap', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem', 'vw' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__list' => 'row-gap: {{SIZE}}{{UNIT}};',
				),
				'description' => esc_html__( 'Empty = design default (fluid 28–40px, tablet 32px, mobile 22px).', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'box_padding',
			array(
				'label'       => esc_html__( 'Padding', 'psw-widgets' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => array( 'px', 'em', 'rem', '%', 'vh', 'vw' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__sticky' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'   => 'before',
				'description' => esc_html__( 'Empty = design default (fluid 24–64px vertical, 16–26px horizontal).', 'psw-widgets' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'box_background',
				'label'    => esc_html__( 'Background', 'psw-widgets' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .psw-steps',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Step item (card).
	 */
	private function register_style_item() {
		$this->start_controls_section(
			'section_style_item',
			array(
				'label' => esc_html__( 'Step Item', 'psw-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'item_padding',
			array(
				'label'       => esc_html__( 'Padding', 'psw-widgets' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => array( 'px', 'em', 'rem', '%' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'description' => esc_html__( 'Empty = design default (top 18–26px, end 0–16px).', 'psw-widgets' ),
			)
		);

		$this->add_responsive_control(
			'item_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'psw-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_item' );

		$this->start_controls_tab(
			'tab_item_normal',
			array( 'label' => esc_html__( 'Normal', 'psw-widgets' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'item_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .psw-steps__item',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'item_border',
				'selector' => '{{WRAPPER}} .psw-steps__item',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .psw-steps__item',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_item_hover',
			array( 'label' => esc_html__( 'Hover', 'psw-widgets' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'item_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .psw-steps__item:hover',
			)
		);

		$this->add_control(
			'item_border_color_hover',
			array(
				'label'     => esc_html__( 'Border Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow_hover',
				'selector' => '{{WRAPPER}} .psw-steps__item:hover',
			)
		);

		$this->add_control(
			'hover_duration',
			array(
				'label'      => esc_html__( 'Transition Duration', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 's', 'ms' ),
				'range'      => $this->get_time_range(),
				'default'    => array(
					'unit' => 's',
					'size' => 0.3,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-hover-duration: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style: Top line (+ scroll track and hover accent).
	 */
	private function register_style_line() {
		$this->start_controls_section(
			'section_style_line',
			array(
				'label'     => esc_html__( 'Top Line', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_line' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'line_thickness',
			array(
				'label'      => esc_html__( 'Thickness', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 20,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Width', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%'  => array(
						'min' => 5,
						'max' => 100,
					),
					'px' => array(
						'min' => 10,
						'max' => 600,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-line-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_line' );

		$this->start_controls_tab(
			'tab_line_normal',
			array( 'label' => esc_html__( 'Normal', 'psw-widgets' ) )
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'default'   => '#C4C4C4',
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-line-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_line_hover',
			array( 'label' => esc_html__( 'Hover', 'psw-widgets' ) )
		);

		$this->add_control(
			'line_color_hover',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item:hover' => '--psw-line-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'line_track_color',
			array(
				'label'       => esc_html__( 'Track Color', 'psw-widgets' ),
				'type'        => Controls_Manager::COLOR,
				'global'      => array( 'active' => true ),
				'description' => esc_html__( 'The faint line the scroll fill runs along. Default: 8% black.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-track-color: {{VALUE}};',
				),
				'separator'   => 'before',
				'condition'   => array( 'line_scrub' => 'yes' ),
			)
		);

		$this->add_control(
			'line_accent_color',
			array(
				'label'     => esc_html__( 'Hover Fill Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'default'   => '#1A1A1A',
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-accent-color: {{VALUE}};',
				),
				'separator' => 'before',
				'condition' => array( 'hover_effect' => 'yes' ),
			)
		);

		$this->add_control(
			'line_accent_duration',
			array(
				'label'      => esc_html__( 'Hover Fill Duration', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 's', 'ms' ),
				'range'      => $this->get_time_range(),
				'default'    => array(
					'unit' => 's',
					'size' => 0.5,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-hover-fill-duration: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'hover_effect' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Shared style controls for a text element (number / title / description).
	 *
	 * @param string $prefix      Control id prefix.
	 * @param string $selector    Element class (without {{WRAPPER}}).
	 * @param string $color       Default color.
	 * @param string $margin_note Description for the margin control.
	 */
	private function add_text_style_controls( $prefix, $selector, $color, $margin_note ) {
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => $prefix . '_typography',
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => $prefix . '_text_shadow',
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);

		$this->start_controls_tabs( 'tabs_' . $prefix );

		$this->start_controls_tab(
			'tab_' . $prefix . '_normal',
			array( 'label' => esc_html__( 'Normal', 'psw-widgets' ) )
		);

		$this->add_control(
			$prefix . '_color',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'default'   => $color,
				'selectors' => array(
					'{{WRAPPER}} ' . $selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_' . $prefix . '_hover',
			array( 'label' => esc_html__( 'Item Hover', 'psw-widgets' ) )
		);

		$this->add_control(
			$prefix . '_color_hover',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item:hover ' . $selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			$prefix . '_align',
			array(
				'label'     => esc_html__( 'Alignment', 'psw-widgets' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => $this->get_align_options( 'text' === $prefix ),
				'selectors' => array(
					'{{WRAPPER}} ' . $selector => 'text-align: {{VALUE}};',
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			$prefix . '_margin',
			array(
				'label'       => esc_html__( 'Margin', 'psw-widgets' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => array( 'px', 'em', 'rem', '%' ),
				'selectors'   => array(
					'{{WRAPPER}} ' . $selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'description' => $margin_note,
			)
		);
	}

	/**
	 * Style: Number.
	 */
	private function register_style_number() {
		$this->start_controls_section(
			'section_style_number',
			array(
				'label'     => esc_html__( 'Number', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_number' => 'yes' ),
			)
		);

		$this->add_text_style_controls(
			'number',
			'.psw-steps__number',
			'#5A5A5A',
			esc_html__( 'Empty = design default (bottom 10–16px; 0 in Inline layout). Typography default: 20–26px, weight 300.', 'psw-widgets' )
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Title.
	 */
	private function register_style_title() {
		$this->start_controls_section(
			'section_style_title',
			array(
				'label'     => esc_html__( 'Title', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_text_style_controls(
			'title',
			'.psw-steps__title',
			'#1A1A1A',
			esc_html__( 'Empty = design default (bottom 8–12px, mobile 4px). Typography default: 17–19px, weight 700.', 'psw-widgets' )
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Description.
	 */
	private function register_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label'     => esc_html__( 'Description', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_text' => 'yes' ),
			)
		);

		$this->add_text_style_controls(
			'text',
			'.psw-steps__text',
			'#444444',
			esc_html__( 'Empty = design default (0). Typography default: 14px, line height 1.75.', 'psw-widgets' )
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Link arrow.
	 */
	private function register_style_arrow() {
		$this->start_controls_section(
			'section_style_arrow',
			array(
				'label'     => esc_html__( 'Link Arrow', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'arrow_size',
			array(
				'label'       => esc_html__( 'Size', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'em', 'px' ),
				'range'       => array(
					'em' => array(
						'min'  => 0.4,
						'max'  => 3,
						'step' => 0.05,
					),
					'px' => array(
						'min' => 6,
						'max' => 60,
					),
				),
				'description' => esc_html__( 'Default 0.8em (relative to the title).', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-arrow-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'arrow_gap',
			array(
				'label'      => esc_html__( 'Spacing', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'em', 'px' ),
				'range'      => array(
					'em' => array(
						'min'  => 0,
						'max'  => 3,
						'step' => 0.05,
					),
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__item' => '--psw-arrow-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_arrow' );

		$this->start_controls_tab(
			'tab_arrow_normal',
			array( 'label' => esc_html__( 'Normal', 'psw-widgets' ) )
		);

		$this->add_control(
			'arrow_color',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__arrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_arrow_hover',
			array( 'label' => esc_html__( 'Item Hover', 'psw-widgets' ) )
		);

		$this->add_control(
			'arrow_color_hover',
			array(
				'label'     => esc_html__( 'Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__item:hover .psw-steps__arrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style: Media (image column).
	 */
	private function register_style_media() {
		$this->start_controls_section(
			'section_style_media',
			array(
				'label'     => esc_html__( 'Media', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_media' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'media_width',
			array(
				'label'          => esc_html__( 'Image Column Width', 'psw-widgets' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => array( '%', 'px' ),
				'range'          => array(
					'%'  => array(
						'min' => 15,
						'max' => 80,
					),
					'px' => array(
						'min' => 120,
						'max' => 1000,
					),
				),
				'default'        => array(
					'unit' => '%',
					'size' => 42,
				),
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_gap',
			array(
				'label'       => esc_html__( 'Gap', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem', 'vw' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'description' => esc_html__( 'Empty = fluid 24–80px.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'media_valign',
			array(
				'label'                => esc_html__( 'Vertical Alignment', 'psw-widgets' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'top'    => array(
						'title' => esc_html__( 'Top', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-top',
					),
					'middle' => array(
						'title' => esc_html__( 'Middle', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'bottom' => array(
						'title' => esc_html__( 'Bottom', 'psw-widgets' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'default'              => 'middle',
				'selectors_dictionary' => array(
					'top'    => 'start',
					'middle' => 'center',
					'bottom' => 'end',
				),
				'selectors'            => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_ratio',
			array(
				'label'          => esc_html__( 'Aspect Ratio', 'psw-widgets' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4 / 5',
				'mobile_default' => '16 / 9',
				'options'        => array(
					'1 / 1'  => '1:1',
					'4 / 5'  => '4:5',
					'3 / 4'  => '3:4',
					'2 / 3'  => '2:3',
					'4 / 3'  => '4:3',
					'3 / 2'  => '3:2',
					'16 / 9' => '16:9',
					'21 / 9' => '21:9',
				),
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-ratio: {{VALUE}};',
				),
				'render_type'    => 'template',
			)
		);

		$this->add_responsive_control(
			'media_max_height',
			array(
				'label'       => esc_html__( 'Max Height', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'vh', 'px' ),
				'range'       => array(
					'vh' => array(
						'min' => 20,
						'max' => 100,
					),
					'px' => array(
						'min' => 100,
						'max' => 1200,
					),
				),
				'description' => esc_html__( 'Empty = 70% of the screen height, so the pinned section fits.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-max-h: {{SIZE}}{{UNIT}};',
				),
				'render_type' => 'template',
			)
		);

		$this->add_control(
			'media_fit',
			array(
				'label'     => esc_html__( 'Object Fit', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Cover', 'psw-widgets' ),
					'contain' => esc_html__( 'Contain', 'psw-widgets' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-fit: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'media_bg',
			array(
				'label'     => esc_html__( 'Background Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__media' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'psw-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'media_border',
				'selector' => '{{WRAPPER}} .psw-steps__media',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'media_shadow',
				'selector' => '{{WRAPPER}} .psw-steps__media',
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'name'     => 'media_filters',
				'selector' => '{{WRAPPER}} .psw-steps__img',
			)
		);

		$this->add_control(
			'media_duration',
			array(
				'label'      => esc_html__( 'Transition Duration', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 's', 'ms' ),
				'range'      => $this->get_time_range(),
				'default'    => array(
					'unit' => 's',
					'size' => 0.7,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-media-duration: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Progress indicator (counter + bar).
	 */
	private function register_style_indicator() {
		$this->start_controls_section(
			'section_style_indicator',
			array(
				'label'     => esc_html__( 'Progress Indicator', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'animation_mode'      => 'pinned',
					'progress_indicator!' => 'none',
				),
			)
		);

		$this->add_responsive_control(
			'indicator_spacing',
			array(
				'label'       => esc_html__( 'Distance from Steps', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'em', 'rem', 'vh' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'description' => esc_html__( 'Empty = fluid 20–36px.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-meta-gap: {{SIZE}}{{UNIT}};',
				),
				'render_type' => 'template',
			)
		);

		$this->add_responsive_control(
			'indicator_inner_gap',
			array(
				'label'      => esc_html__( 'Counter to Bar Spacing', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps__meta' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'progress_indicator' => 'both' ),
			)
		);

		$this->add_control(
			'heading_counter',
			array(
				'label'     => esc_html__( 'Counter', 'psw-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'progress_indicator' => array( 'counter', 'both' ) ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'counter_typography',
				'selector'  => '{{WRAPPER}} .psw-steps__counter',
				'condition' => array( 'progress_indicator' => array( 'counter', 'both' ) ),
			)
		);

		$this->add_control(
			'counter_color',
			array(
				'label'     => esc_html__( 'Total Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__counter' => 'color: {{VALUE}};',
				),
				'condition' => array( 'progress_indicator' => array( 'counter', 'both' ) ),
			)
		);

		$this->add_control(
			'counter_current_color',
			array(
				'label'     => esc_html__( 'Current Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps__counter-current' => 'color: {{VALUE}};',
				),
				'condition' => array( 'progress_indicator' => array( 'counter', 'both' ) ),
			)
		);

		$this->add_control(
			'heading_bar',
			array(
				'label'     => esc_html__( 'Progress Bar', 'psw-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->add_responsive_control(
			'bar_height',
			array(
				'label'      => esc_html__( 'Thickness', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 20,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-bar-height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->add_responsive_control(
			'bar_width',
			array(
				'label'       => esc_html__( 'Max Width', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px', '%' ),
				'range'       => array(
					'px' => array(
						'min' => 40,
						'max' => 1200,
					),
				),
				'description' => esc_html__( 'Empty = full width.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-bar-width: {{SIZE}}{{UNIT}};',
				),
				'condition'   => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->add_control(
			'bar_track_color',
			array(
				'label'     => esc_html__( 'Track Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps' => '--psw-bar-track: {{VALUE}};',
				),
				'condition' => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->add_control(
			'bar_color',
			array(
				'label'     => esc_html__( 'Fill Color', 'psw-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps' => '--psw-bar-color: {{VALUE}};',
				),
				'condition' => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->add_control(
			'bar_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 20,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-bar-radius: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'progress_indicator' => array( 'bar', 'both' ) ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: Animation timing.
	 */
	private function register_style_animation() {
		$this->start_controls_section(
			'section_style_animation',
			array(
				'label'     => esc_html__( 'Animation', 'psw-widgets' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'animation_mode!' => 'none' ),
			)
		);

		$time_units = array( 's', 'ms' );
		$time_range = $this->get_time_range();

		$this->add_control(
			'line_duration',
			array(
				'label'      => esc_html__( 'Line Duration', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => $time_units,
				'range'      => $time_range,
				'default'    => array(
					'unit' => 's',
					'size' => 0.7,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-line-duration: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'show_line' => 'yes' ),
			)
		);

		$this->add_control(
			'reveal_duration',
			array(
				'label'      => esc_html__( 'Content Duration', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => $time_units,
				'range'      => $time_range,
				'default'    => array(
					'unit' => 's',
					'size' => 0.6,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-reveal-duration: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'delay_base',
			array(
				'label'      => esc_html__( 'Content Delay', 'psw-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => $time_units,
				'range'      => $time_range,
				'default'    => array(
					'unit' => 's',
					'size' => 0.15,
				),
				'selectors'  => array(
					'{{WRAPPER}} .psw-steps' => '--psw-delay-base: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'delay_step',
			array(
				'label'       => esc_html__( 'Stagger', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => $time_units,
				'range'       => $time_range,
				'default'     => array(
					'unit' => 's',
					'size' => 0.1,
				),
				'description' => esc_html__( 'Extra delay between number, title and description.', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-delay-step: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'reveal_distance',
			array(
				'label'          => esc_html__( 'Slide Distance', 'psw-widgets' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 20,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 12,
				),
				'selectors'      => array(
					'{{WRAPPER}} .psw-steps' => '--psw-distance: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'reveal_easing',
			array(
				'label'     => esc_html__( 'Easing', 'psw-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cubic-bezier(0.22, 0.61, 0.36, 1)',
				'options'   => array(
					'cubic-bezier(0.22, 0.61, 0.36, 1)' => esc_html__( 'Smooth (default)', 'psw-widgets' ),
					'ease'                              => esc_html__( 'Ease', 'psw-widgets' ),
					'ease-out'                          => esc_html__( 'Ease Out', 'psw-widgets' ),
					'ease-in-out'                       => esc_html__( 'Ease In Out', 'psw-widgets' ),
					'linear'                            => esc_html__( 'Linear', 'psw-widgets' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .psw-steps' => '--psw-ease: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dim_opacity',
			array(
				'label'       => esc_html__( 'Earlier Steps Opacity', 'psw-widgets' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array(
					'px' => array(
						'min'  => 0.05,
						'max'  => 1,
						'step' => 0.05,
					),
				),
				'default'     => array( 'size' => 0.35 ),
				'description' => esc_html__( 'Used by "Highlight Current Step".', 'psw-widgets' ),
				'selectors'   => array(
					'{{WRAPPER}} .psw-steps' => '--psw-dim-opacity: {{SIZE}};',
				),
				'separator'   => 'before',
				'condition'   => array( 'focus_current' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * Render helpers
	 * ------------------------------------------------------------------ */

	/**
	 * A slider setting as array( size, unit ), or $fallback when it is empty
	 * (an empty tablet value inherits desktop, like Elementor does).
	 *
	 * @param array $settings Widget settings.
	 * @param string $key     Setting key.
	 * @param array  $fallback Value to use when unset.
	 * @return array
	 */
	private function get_slider_value( array $settings, $key, array $fallback ) {
		if ( isset( $settings[ $key ]['size'] ) && is_numeric( $settings[ $key ]['size'] ) && (float) $settings[ $key ]['size'] > 0 ) {
			return array(
				'size' => (float) $settings[ $key ]['size'],
				'unit' => ! empty( $settings[ $key ]['unit'] ) ? (string) $settings[ $key ]['unit'] : 'px',
			);
		}
		return $fallback;
	}

	/**
	 * The "sizes" attribute for step images: how wide the image column is
	 * on screen, so the browser picks a file from srcset that is not larger
	 * than needed. Mirrors the CSS breakpoints: ≤767px the image is full
	 * width; above that it is the "Image Column Width" control. A percentage
	 * is of the layout, which is never wider than the viewport, so "vw" is a
	 * safe upper bound; "Content Max Width" in px caps it on wide screens.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function get_media_sizes_attr( array $settings ) {
		$desktop = $this->get_slider_value( $settings, 'media_width', array( 'size' => 42, 'unit' => '%' ) );
		$tablet  = $this->get_slider_value( $settings, 'media_width_tablet', $desktop );
		$content = $this->get_slider_value( $settings, 'content_width', array( 'size' => 1240, 'unit' => 'px' ) );

		$to_length = function ( array $width ) {
			if ( 'px' === $width['unit'] ) {
				return round( $width['size'] ) . 'px';
			}
			return round( min( $width['size'], 100 ) ) . 'vw';
		};

		$parts      = array( '(max-width: 767px) 100vw', '(max-width: 1024px) ' . $to_length( $tablet ) );
		$content_px ='px' === $content['unit'] ? round( $content['size'] ) : 0;

		if ( '%' === $desktop['unit'] && $content_px > 0 ) {
			if ( $content_px > 1024 ) {
				$parts[] = '(max-width: ' . $content_px . 'px) ' . $to_length( $desktop );
			}
			$parts[] = round( $content_px * min( $desktop['size'], 100 ) / 100 ) . 'px';
		} else {
			$parts[] = $to_length( $desktop );
		}

		return implode( ', ', $parts );
	}

	/**
	 * Image markup for one step (or '' when the step has no image).
	 *
	 * @param array $step     Repeater item.
	 * @param array $settings Widget settings (image size).
	 * @param bool  $eager    Load eagerly with high priority.
	 * @return string
	 */
	private function get_step_image_html( array $step, array $settings, $eager ) {
		$image = ( isset( $step['step_image'] ) && is_array( $step['step_image'] ) ) ? $step['step_image'] : array();
		$id    = ! empty( $image['id'] ) ? absint( $image['id'] ) : 0;
		$url   = ! empty( $image['url'] ) ? (string) $image['url'] : '';

		if ( ! $id && '' === $url ) {
			return '';
		}

		// Alt text: custom field → attachment alt → step title.
		$alt = isset( $step['step_image_alt'] ) ? trim( (string) $step['step_image_alt'] ) : '';
		if ( '' === $alt && $id ) {
			$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		}
		if ( '' === $alt && ! empty( $image['alt'] ) ) {
			$alt = trim( (string) $image['alt'] );
		}
		if ( '' === $alt && isset( $step['step_title'] ) ) {
			$alt = trim( wp_strip_all_tags( (string) $step['step_title'] ) );
		}

		$attrs = array(
			'class'    => 'psw-steps__img',
			'alt'      => $alt,
			'decoding' => 'async',
			'loading'  => $eager ? 'eager' : 'lazy',
		);
		if ( $eager ) {
			$attrs['fetchpriority'] = 'high';
		}

		$size = ! empty( $settings['media_image_size'] ) ? (string) $settings['media_image_size'] : 'large';

		// Media library image in a registered size: WordPress adds srcset, width and height.
		// "sizes" is ours: WordPress would assume the image is as wide as the file itself
		// (e.g. 1024px), while the image column is only part of the layout.
		if ( $id && 'custom' !== $size ) {
			$attrs['sizes'] = $this->get_media_sizes_attr( $settings );
			$html           = wp_get_attachment_image( $id, $size, false, $attrs );
			if ( $html ) {
				return $html;
			}
		}

		// Custom size or an external / dynamic URL.
		$src = $url;
		if ( $id && 'custom' === $size ) {
			$custom = Group_Control_Image_Size::get_attachment_image_src( $id, 'media_image', $settings );
			if ( $custom ) {
				$src = $custom;
			}
			if ( ! empty( $settings['media_image_custom_dimension']['width'] ) ) {
				$attrs['width'] = absint( $settings['media_image_custom_dimension']['width'] );
			}
			if ( ! empty( $settings['media_image_custom_dimension']['height'] ) ) {
				$attrs['height'] = absint( $settings['media_image_custom_dimension']['height'] );
			}
		}

		if ( '' === $src ) {
			return '';
		}

		$html = '<img src="' . esc_url( $src ) . '"';
		foreach ( $attrs as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
		return $html . '>';
	}

	/* ---------------------------------------------------------------------
	 * Render
	 * ------------------------------------------------------------------ */

	protected function render() {
		$settings = $this->get_settings_for_display();

		$steps = ( ! empty( $settings['steps'] ) && is_array( $settings['steps'] ) ) ? array_values( $settings['steps'] ) : array();
		if ( empty( $steps ) ) {
			return;
		}

		$is_on = function ( $key ) use ( $settings ) {
			return isset( $settings[ $key ] ) && 'yes' === $settings[ $key ];
		};

		$total       = count( $steps );
		$show_line   = $is_on( 'show_line' );
		$show_number = $is_on( 'show_number' );
		$show_title  = $is_on( 'show_title' );
		$show_text   = $is_on( 'show_text' );
		$show_media  = $is_on( 'show_media' );
		$padded      = ! isset( $settings['number_format'] ) || 'plain' !== $settings['number_format'];
		$title_tag   = Utils::validate_html_tag( ! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'h3' );

		$mode = isset( $settings['animation_mode'] ) ? $settings['animation_mode'] : 'pinned';
		if ( ! in_array( $mode, array( 'pinned', 'reveal', 'none' ), true ) ) {
			$mode = 'pinned';
		}

		$indicator = ( 'pinned' === $mode && isset( $settings['progress_indicator'] ) ) ? $settings['progress_indicator'] : 'none';
		if ( ! in_array( $indicator, array( 'none', 'counter', 'bar', 'both' ), true ) ) {
			$indicator = 'none';
		}

		$enter = 80;
		if ( isset( $settings['enter_point']['size'] ) && is_numeric( $settings['enter_point']['size'] ) ) {
			$enter = max( 0, min( 100, (float) $settings['enter_point']['size'] ) );
		}

		$has_icon = ! empty( $settings['link_icon']['value'] );

		$classes = array( 'psw-steps' );
		if ( ! $show_number ) {
			$classes[] = 'psw-steps--no-number';
		}
		if ( $show_line && 'pinned' === $mode && $is_on( 'line_scrub' ) ) {
			$classes[] = 'psw-steps--scrub';
		}
		if ( 'none' !== $mode && $is_on( 'focus_current' ) ) {
			$classes[] = 'psw-steps--focus';
		}
		if ( 'none' !== $mode && isset( $settings['title_reveal'] ) && 'mask' === $settings['title_reveal'] ) {
			$classes[] = 'psw-steps--mask';
		}
		if ( $show_line && $is_on( 'hover_effect' ) ) {
			$classes[] = 'psw-steps--hover';
		}
		if ( isset( $settings['arrow_visibility'] ) && 'always' === $settings['arrow_visibility'] ) {
			$classes[] = 'psw-steps--arrow-always';
		}
		if ( $show_media ) {
			$classes[] = 'psw-steps--has-media';
			if ( isset( $settings['media_position'] ) && 'end' === $settings['media_position'] ) {
				$classes[] = 'psw-steps--media-end';
			}
			if ( isset( $settings['media_effect'] ) && 'zoom' === $settings['media_effect'] ) {
				$classes[] = 'psw-steps--media-zoom';
			}
		}
		if ( 'none' !== $indicator && isset( $settings['indicator_position'] ) && 'bottom' === $settings['indicator_position'] ) {
			$classes[] = 'psw-steps--meta-bottom';
		}

		$this->add_render_attribute(
			'wrapper',
			array(
				'class'           => $classes,
				'data-psw-steps'  => '1',
				'data-psw-mode'   => $mode,
				'data-psw-enter'  => (string) ( $enter / 100 ),
				'data-psw-editor' => $is_on( 'animate_in_editor' ) ? 'yes' : 'no',
				'style'           => '--psw-steps: ' . $total . ';',
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="psw-steps__sticky">
				<?php if ( $show_media ) : ?>
					<div class="psw-steps__layout">
						<div class="psw-steps__media">
							<?php
							// Only the active image and its neighbour are rendered at first; the
							// rest are display:none (see CSS), so lazy loading skips them until
							// the scroll gets close to their step.
							$media_count = 0;
							foreach ( $steps as $index => $step ) :
								$image_html = $this->get_step_image_html( $step, $settings, 0 === $media_count && $is_on( 'media_eager' ) );
								if ( '' === $image_html ) {
									continue;
								}
								$media_state = 0 === $media_count ? ' is-active' : ( 1 === $media_count ? ' is-near' : '' );
								?>
								<figure class="psw-steps__media-item elementor-repeater-item-<?php echo esc_attr( isset( $step['_id'] ) ? $step['_id'] : '' ); ?><?php echo esc_attr( $media_state ); ?>" data-psw-index="<?php echo esc_attr( $index ); ?>">
									<?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in get_step_image_html(). ?>
								</figure>
								<?php
								++$media_count;
							endforeach;
							?>
						</div>
						<div class="psw-steps__content">
				<?php endif; ?>

				<?php if ( 'none' !== $indicator ) : ?>
					<div class="psw-steps__meta" aria-hidden="true">
						<?php if ( 'bar' !== $indicator ) : ?>
							<span class="psw-steps__counter" data-psw-pad="<?php echo $padded ? '1' : '0'; ?>"><span class="psw-steps__counter-current"><?php echo esc_html( $padded ? '01' : '1' ); ?></span><span class="psw-steps__counter-sep">/</span><span class="psw-steps__counter-total"><?php echo esc_html( $padded ? sprintf( '%02d', $total ) : (string) $total ); ?></span></span>
						<?php endif; ?>
						<?php if ( 'counter' !== $indicator ) : ?>
							<span class="psw-steps__bar"><span class="psw-steps__bar-fill"></span></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<ol class="psw-steps__list" role="list">
					<?php
					foreach ( $steps as $index => $step ) :
						$custom_number = isset( $step['step_number'] ) ? trim( (string) $step['step_number'] ) : '';
						$title         = isset( $step['step_title'] ) ? (string) $step['step_title'] : '';
						$text          = isset( $step['step_text'] ) ? (string) $step['step_text'] : '';
						$has_link      = ! empty( $step['step_link']['url'] );

						if ( '' !== $custom_number ) {
							$number = $custom_number;
						} else {
							$number = $padded ? sprintf( '%02d', $index + 1 ) : (string) ( $index + 1 );
						}

						$title_key = $this->get_repeater_setting_key( 'step_title', 'steps', $index );
						$text_key  = $this->get_repeater_setting_key( 'step_text', 'steps', $index );
						$link_key  = $this->get_repeater_setting_key( 'step_link', 'steps', $index );

						$this->add_render_attribute( $title_key, 'class', 'psw-steps__title-text' );
						$this->add_inline_editing_attributes( $title_key, 'none' );

						$this->add_render_attribute( $text_key, 'class', 'psw-steps__text' );
						$this->add_inline_editing_attributes( $text_key, 'none' );

						if ( $has_link ) {
							$this->add_render_attribute( $link_key, 'class', array( 'psw-steps__title-inner', 'psw-steps__link' ) );
							$this->add_link_attributes( $link_key, $step['step_link'] );
						}
						?>
						<li class="psw-steps__item elementor-repeater-item-<?php echo esc_attr( isset( $step['_id'] ) ? $step['_id'] : '' ); ?>">
							<?php if ( $show_line ) : ?>
								<span class="psw-steps__line" aria-hidden="true"></span>
							<?php endif; ?>
							<?php if ( $show_number ) : ?>
								<span class="psw-steps__number" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
							<?php endif; ?>
							<?php if ( $show_title && '' !== $title ) : ?>
								<<?php Utils::print_validated_html_tag( $title_tag ); ?> class="psw-steps__title">
									<?php if ( $has_link ) : ?>
										<a <?php $this->print_render_attribute_string( $link_key ); ?>><span <?php $this->print_render_attribute_string( $title_key ); ?>><?php echo wp_kses_post( $title ); ?></span><?php if ( $has_icon ) : ?><span class="psw-steps__arrow" aria-hidden="true"><?php Icons_Manager::render_icon( $settings['link_icon'], array( 'aria-hidden' => 'true' ) ); ?></span><?php endif; ?></a>
									<?php else : ?>
										<span class="psw-steps__title-inner"><span <?php $this->print_render_attribute_string( $title_key ); ?>><?php echo wp_kses_post( $title ); ?></span></span>
									<?php endif; ?>
								</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
							<?php endif; ?>
							<?php if ( $show_text && '' !== $text ) : ?>
								<p <?php $this->print_render_attribute_string( $text_key ); ?>><?php echo wp_kses_post( $text ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>

				<?php if ( $show_media ) : ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Editor live-preview template. Mirrors render().
	 */
	protected function content_template() {
		?>
		<#
		var steps = ( settings.steps && settings.steps.length ) ? settings.steps : [];
		if ( steps.length ) {
			var isOn       = function( key ) { return 'yes' === settings[ key ]; },
				total      = steps.length,
				showLine   = isOn( 'show_line' ),
				showNumber = isOn( 'show_number' ),
				showTitle  = isOn( 'show_title' ),
				showText   = isOn( 'show_text' ),
				showMedia  = isOn( 'show_media' ),
				padded     = 'plain' !== settings.number_format,
				titleTag   = elementor.helpers.validateHTMLTag( settings.title_tag || 'h3' ),
				mode       = settings.animation_mode,
				indicator  = 'none',
				enter      = 80,
				classes    = [ 'psw-steps' ],
				iconHTML   = ( settings.link_icon && settings.link_icon.value ) ? elementor.helpers.renderIcon( view, settings.link_icon, { 'aria-hidden': 'true' }, 'i', 'object' ) : null,
				arrowHTML  = ( iconHTML && iconHTML.rendered ) ? iconHTML.value : '',
				pad        = function( n ) { return padded && n < 10 ? '0' + n : String( n ); };

			if ( [ 'pinned', 'reveal', 'none' ].indexOf( mode ) === -1 ) {
				mode = 'pinned';
			}
			if ( 'pinned' === mode && [ 'counter', 'bar', 'both' ].indexOf( settings.progress_indicator ) > -1 ) {
				indicator = settings.progress_indicator;
			}
			if ( settings.enter_point && '' !== settings.enter_point.size && ! isNaN( parseFloat( settings.enter_point.size ) ) ) {
				enter = Math.max( 0, Math.min( 100, parseFloat( settings.enter_point.size ) ) );
			}

			if ( ! showNumber ) { classes.push( 'psw-steps--no-number' ); }
			if ( showLine && 'pinned' === mode && isOn( 'line_scrub' ) ) { classes.push( 'psw-steps--scrub' ); }
			if ( 'none' !== mode && isOn( 'focus_current' ) ) { classes.push( 'psw-steps--focus' ); }
			if ( 'none' !== mode && 'mask' === settings.title_reveal ) { classes.push( 'psw-steps--mask' ); }
			if ( showLine && isOn( 'hover_effect' ) ) { classes.push( 'psw-steps--hover' ); }
			if ( 'always' === settings.arrow_visibility ) { classes.push( 'psw-steps--arrow-always' ); }
			if ( showMedia ) {
				classes.push( 'psw-steps--has-media' );
				if ( 'end' === settings.media_position ) { classes.push( 'psw-steps--media-end' ); }
				if ( 'zoom' === settings.media_effect ) { classes.push( 'psw-steps--media-zoom' ); }
			}
			if ( 'none' !== indicator && 'bottom' === settings.indicator_position ) { classes.push( 'psw-steps--meta-bottom' ); }

			view.addRenderAttribute( 'wrapper', {
				'class': classes,
				'data-psw-steps': '1',
				'data-psw-mode': mode,
				'data-psw-enter': enter / 100,
				'data-psw-editor': isOn( 'animate_in_editor' ) ? 'yes' : 'no',
				'style': '--psw-steps: ' + total + ';'
			} );
			#>
			<div {{{ view.getRenderAttributeString( 'wrapper' ) }}}>
				<div class="psw-steps__sticky">
					<# if ( showMedia ) { #>
						<div class="psw-steps__layout">
							<div class="psw-steps__media">
								<#
								var mediaCount = 0;
								_.each( steps, function( step, index ) {
									if ( ! step.step_image || ( ! step.step_image.id && ! step.step_image.url ) ) { return; }
									var imageUrl = elementor.imagesManager.getImageUrl( {
										id: step.step_image.id,
										url: step.step_image.url,
										size: settings.media_image_size,
										dimension: settings.media_image_custom_dimension,
										model: view.getEditModel()
									} );
									if ( ! imageUrl ) { return; }
									var alt = step.step_image_alt || step.step_image.alt || step.step_title || '';
									#>
									<figure class="psw-steps__media-item elementor-repeater-item-{{ step._id }}<# if ( 0 === mediaCount ) { #> is-active<# } else if ( 1 === mediaCount ) { #> is-near<# } #>" data-psw-index="{{ index }}">
										<img src="{{ imageUrl }}" class="psw-steps__img" alt="{{ alt }}" decoding="async" loading="lazy">
									</figure>
									<# mediaCount++;
								} ); #>
							</div>
							<div class="psw-steps__content">
					<# } #>

					<# if ( 'none' !== indicator ) { #>
						<div class="psw-steps__meta" aria-hidden="true">
							<# if ( 'bar' !== indicator ) { #>
								<span class="psw-steps__counter" data-psw-pad="{{ padded ? '1' : '0' }}"><span class="psw-steps__counter-current">{{ pad( 1 ) }}</span><span class="psw-steps__counter-sep">/</span><span class="psw-steps__counter-total">{{ pad( total ) }}</span></span>
							<# } #>
							<# if ( 'counter' !== indicator ) { #>
								<span class="psw-steps__bar"><span class="psw-steps__bar-fill"></span></span>
							<# } #>
						</div>
					<# } #>

					<ol class="psw-steps__list" role="list">
						<# _.each( steps, function( step, index ) {
							var customNumber = step.step_number ? String( step.step_number ).trim() : '',
								title        = step.step_title ? String( step.step_title ) : '',
								text         = step.step_text ? String( step.step_text ) : '',
								hasLink      = !! ( step.step_link && step.step_link.url ),
								number       = '' !== customNumber ? customNumber : pad( index + 1 ),
								titleKey     = view.getRepeaterSettingKey( 'step_title', 'steps', index ),
								textKey      = view.getRepeaterSettingKey( 'step_text', 'steps', index );

							view.addRenderAttribute( titleKey, 'class', 'psw-steps__title-text' );
							view.addInlineEditingAttributes( titleKey, 'none' );

							view.addRenderAttribute( textKey, 'class', 'psw-steps__text' );
							view.addInlineEditingAttributes( textKey, 'none' );
						#>
							<li class="psw-steps__item elementor-repeater-item-{{ step._id }}">
								<# if ( showLine ) { #>
									<span class="psw-steps__line" aria-hidden="true"></span>
								<# } #>
								<# if ( showNumber ) { #>
									<span class="psw-steps__number" aria-hidden="true">{{ number }}</span>
								<# } #>
								<# if ( showTitle && '' !== title ) { #>
									<{{ titleTag }} class="psw-steps__title">
										<# if ( hasLink ) { #>
											<a class="psw-steps__title-inner psw-steps__link" href="{{ step.step_link.url }}"><span {{{ view.getRenderAttributeString( titleKey ) }}}>{{{ title }}}</span><# if ( arrowHTML ) { #><span class="psw-steps__arrow" aria-hidden="true">{{{ arrowHTML }}}</span><# } #></a>
										<# } else { #>
											<span class="psw-steps__title-inner"><span {{{ view.getRenderAttributeString( titleKey ) }}}>{{{ title }}}</span></span>
										<# } #>
									</{{ titleTag }}>
								<# } #>
								<# if ( showText && '' !== text ) { #>
									<p {{{ view.getRenderAttributeString( textKey ) }}}>{{{ text }}}</p>
								<# } #>
							</li>
						<# } ); #>
					</ol>

					<# if ( showMedia ) { #>
							</div>
						</div>
					<# } #>
				</div>
			</div>
		<# } #>
		<?php
	}
}
