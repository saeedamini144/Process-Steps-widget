<?php
/**
 * Plugin Name:       PSW Elementor Widgets
 * Plugin URI:		  https://github.com/saeedamini144/Process-Steps-widget
 * Description:       Custom Elementor widgets. Includes "Process Steps" – a sticky, scroll-driven step reveal.
 * Version:           1.1.1
 * Author:            Saeed Amini
 * Author URI:        https://github.com/saeedamini144
 * License:           GPL-2.0-or-later
 * Text Domain:       psw-widgets
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Elementor tested up to: 3.30.0
 * Elementor Pro tested up to: 3.30.0
 *
 * @package PSW_Widgets
 */

namespace PSW_Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PSW_WIDGETS_VERSION', '1.1.1' );
define( 'PSW_WIDGETS_FILE', __FILE__ );
define( 'PSW_WIDGETS_PATH', plugin_dir_path( __FILE__ ) );
define( 'PSW_WIDGETS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin class.
 */
final class Plugin {

	const MINIMUM_ELEMENTOR_VERSION = '3.20.0';
	const MINIMUM_PHP_VERSION       = '7.4';
	const CATEGORY                  = 'psw-widgets';

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ) );
	}

	/**
	 * Load translations.
	 *
	 * The plugin follows the language WordPress itself uses (site language,
	 * or the user's profile language in the admin and the Elementor editor):
	 * - Persian (fa_IR) → languages/psw-widgets-fa_IR.mo
	 * - any other Persian locale (e.g. fa_AF) → falls back to the fa_IR file
	 * - every other language → the original English strings
	 *
	 * A translation in wp-content/languages/plugins/ takes priority, so the
	 * bundled file can be overridden without editing the plugin.
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'psw-widgets', false, dirname( plugin_basename( PSW_WIDGETS_FILE ) ) . '/languages' );

		if ( ! is_textdomain_loaded( 'psw-widgets' ) && 0 === strpos( determine_locale(), 'fa' ) ) {
			load_textdomain( 'psw-widgets', PSW_WIDGETS_PATH . 'languages/psw-widgets-fa_IR.mo' );
		}
	}

	/**
	 * Run compatibility checks, then hook into Elementor.
	 */
	public function on_plugins_loaded() {
		if ( ! $this->is_compatible() ) {
			return;
		}
		add_action( 'elementor/init', array( $this, 'init' ) );
	}

	/**
	 * Check PHP and Elementor requirements; queue admin notices on failure.
	 *
	 * @return bool
	 */
	private function is_compatible() {
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_minimum_php_version' ) );
			return false;
		}

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return false;
		}

		if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_minimum_elementor_version' ) );
			return false;
		}

		return true;
	}

	/**
	 * Print an admin notice.
	 *
	 * @param string $message Message (may contain safe HTML).
	 */
	private function print_notice( $message ) {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}

	/**
	 * Notice: Elementor is not active.
	 */
	public function notice_missing_elementor() {
		$plugin = 'elementor/elementor.php';
		$action = '';

		if ( file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
			$url    = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin ) ), 'activate-plugin_' . $plugin );
			$action = sprintf( ' <a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Activate Elementor', 'psw-widgets' ) );
		} else {
			$url    = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ), 'install-plugin_elementor' );
			$action = sprintf( ' <a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Install Elementor', 'psw-widgets' ) );
		}

		$this->print_notice(
			sprintf(
				/* translators: 1: Plugin name, 2: Elementor. */
				esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'psw-widgets' ),
				'<strong>' . esc_html__( 'PSW Elementor Widgets', 'psw-widgets' ) . '</strong>',
				'<strong>' . esc_html__( 'Elementor', 'psw-widgets' ) . '</strong>'
			) . $action
		);
	}

	/**
	 * Notice: Elementor version too old.
	 */
	public function notice_minimum_elementor_version() {
		$this->print_notice(
			sprintf(
				/* translators: 1: Plugin name, 2: Elementor, 3: Required version. */
				esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'psw-widgets' ),
				'<strong>' . esc_html__( 'PSW Elementor Widgets', 'psw-widgets' ) . '</strong>',
				'<strong>' . esc_html__( 'Elementor', 'psw-widgets' ) . '</strong>',
				esc_html( self::MINIMUM_ELEMENTOR_VERSION )
			)
		);
	}

	/**
	 * Notice: PHP version too old.
	 */
	public function notice_minimum_php_version() {
		$this->print_notice(
			sprintf(
				/* translators: 1: Plugin name, 2: PHP, 3: Required version. */
				esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'psw-widgets' ),
				'<strong>' . esc_html__( 'PSW Elementor Widgets', 'psw-widgets' ) . '</strong>',
				'<strong>PHP</strong>',
				esc_html( self::MINIMUM_PHP_VERSION )
			)
		);
	}

	/**
	 * Hook everything into Elementor.
	 */
	public function init() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Register the widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elements manager.
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			self::CATEGORY,
			array(
				'title' => esc_html__( 'PSW Widgets', 'psw-widgets' ),
				'icon'  => 'eicon-apps',
			)
		);
	}

	/**
	 * Register (not enqueue) widget styles. Elementor enqueues them only
	 * on pages that use the widget, via get_style_depends().
	 */
	public function register_styles() {
		wp_register_style(
			'psw-process-steps',
			PSW_WIDGETS_URL . 'assets/css/process-steps.css',
			array(),
			PSW_WIDGETS_VERSION
		);
	}

	/**
	 * Register (not enqueue) widget scripts. Loaded only via get_script_depends().
	 */
	public function register_scripts() {
		wp_register_script(
			'psw-process-steps',
			PSW_WIDGETS_URL . 'assets/js/process-steps.js',
			array(),
			PSW_WIDGETS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Register widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once PSW_WIDGETS_PATH . 'widgets/class-process-steps.php';

		$widgets_manager->register( new Widgets\Process_Steps() );
	}
}

Plugin::instance();
