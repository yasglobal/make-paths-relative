<?php
/**
 * Make Paths Relative setup.
 *
 * @package MakePathsRelative
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Make Paths Relative class.
 */
final class Make_Paths_Relative {

	/**
	 * Make Paths Relative version.
	 *
	 * @var string
	 */
	public $version = '2.1.1';

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->define_constants();
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Define Make Paths Relative Constants.
	 *
	 * @access private
	 * @since 1.0.0
	 */
	private function define_constants() {
		if ( ! defined( 'MAKE_PATHS_RELATIVE_BASENAME' ) ) {
			define( 'MAKE_PATHS_RELATIVE_BASENAME', plugin_basename( MAKE_PATHS_RELATIVE_FILE ) );
		}

		if ( ! defined( 'MAKE_PATHS_RELATIVE_PATH' ) ) {
			define( 'MAKE_PATHS_RELATIVE_PATH', plugin_dir_path( MAKE_PATHS_RELATIVE_FILE ) );
		}

		if ( ! defined( 'MAKE_PATHS_RELATIVE_VERSION' ) ) {
			define( 'MAKE_PATHS_RELATIVE_VERSION', $this->version );
		}
	}

	/**
	 * Include required files.
	 *
	 * @access private
	 * @since 1.0.0
	 */
	private function includes() {
		include_once MAKE_PATHS_RELATIVE_PATH . 'includes/class-make-paths-relative-frontend.php';
		include_once MAKE_PATHS_RELATIVE_PATH . 'admin/class-make-paths-relative-admin.php';

		new Make_Paths_Relative_Frontend();
		new Make_Paths_Relative_Admin();
	}

	/**
	 * Hook into actions and filters.
	 *
	 * @since 2.0.0
	 * @access private
	 */
	private function init_hooks() {
		register_activation_hook(
			MAKE_PATHS_RELATIVE_FILE,
			array( 'Make_Paths_Relative', 'plugin_activate' )
		);
	}

	/**
	 * Default Settings when the plugin has activated using filter.
	 *
	 * @access public
	 * @since 0.5.3
	 */
	public static function plugin_activate() {
		if ( 1 === (int) apply_filters( 'make_paths_relative_activate_all', '__false' ) ) {
			$default_activate = array(
				'internal_domains' => array(),
				'sources'          => array(
					'remove_domain' => array(
						'body'        => 1,
						'scripts'     => 1,
						'stylesheets' => 1,
					),
				),
			);

			update_option( 'make_paths_relative_settings', $default_activate );
		}
	}
}

new Make_Paths_Relative();
