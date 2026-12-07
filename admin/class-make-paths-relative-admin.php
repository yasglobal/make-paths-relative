<?php
/**
 * Make Paths Relative Admin.
 *
 * @package MakePathsRelative
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create admin menu, add privacy policy etc.
 */
class Make_Paths_Relative_Admin {

	/**
	 * Css file suffix (version number with with extension).
	 *
	 * @var string
	 */
	private $css_suffix = '-' . MAKE_PATHS_RELATIVE_VERSION . '.min.css';

	/**
	 * Initializes WordPress hooks.
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'privacy_policy' ) );
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );

		add_filter(
			'plugin_action_links_' . MAKE_PATHS_RELATIVE_BASENAME,
			array( $this, 'settings_link' )
		);
	}

	/**
	 * Add Settings Pages in the Dashboard Menu.
	 *
	 * @access public
	 * @since 0.2
	 *
	 * @return void
	 */
	public function admin_menu() {
		add_menu_page(
			__( 'Make Paths Relative Settings', 'make-paths-relative' ),
			__( 'Make Paths Relative', 'make-paths-relative' ),
			'activate_plugins',
			'make-paths-relative-settings',
			array( $this, 'admin_settings_page' )
		);
		$settings_page = add_submenu_page(
			'make-paths-relative-settings',
			__( 'Make Paths Relative Settings', 'make-paths-relative' ),
			__( 'Settings', 'make-paths-relative' ),
			'activate_plugins',
			'make-paths-relative-settings',
			array( $this, 'admin_settings_page' )
		);
		$about_page    = add_submenu_page(
			'make-paths-relative-settings',
			__( 'About', 'make-paths-relative' ),
			__( 'About', 'make-paths-relative' ),
			'activate_plugins',
			'make-paths-relative-about-plugins',
			array( $this, 'about_plugin' )
		);

		add_action(
			'admin_print_styles-' . $settings_page . '',
			array( $this, 'add_settings_page_style' )
		);
		add_action(
			'admin_print_styles-' . $about_page . '',
			array( $this, 'add_about_style' )
		);
	}

	/**
	 * Add about page style.
	 *
	 * @access public
	 * @since 2.0.0
	 */
	public function add_about_style() {
		wp_enqueue_style(
			'make-paths-relative-about-style',
			plugins_url(
				'/assets/css/about-plugins' . $this->css_suffix,
				MAKE_PATHS_RELATIVE_FILE
			),
			array(),
			MAKE_PATHS_RELATIVE_VERSION
		);
	}

	/**
	 * Add settings page style.
	 *
	 * @access public
	 * @since 2.0.0
	 */
	public function add_settings_page_style() {
		wp_enqueue_style(
			'make-paths-relative-settings-style',
			plugins_url(
				'/assets/css/admin-style' . $this->css_suffix,
				MAKE_PATHS_RELATIVE_FILE
			),
			array(),
			MAKE_PATHS_RELATIVE_VERSION
		);
	}

	/**
	 * Calls another Function which shows the Settings content.
	 *
	 * @access public
	 * @since 0.2
	 */
	public function admin_settings_page() {
		include_once MAKE_PATHS_RELATIVE_PATH . 'admin/class-make-paths-relative-settings.php';
		new Make_Paths_Relative_Settings();

		add_filter( 'admin_footer_text', array( $this, 'admin_footer_text' ), 1 );
	}

	/**
	 * Add About Plugins Page
	 *
	 * @access public
	 * @since 0.5.6
	 */
	public function about_plugin() {
		include_once MAKE_PATHS_RELATIVE_PATH . 'admin/class-make-paths-relative-about.php';
		new Make_Paths_Relative_About();

		add_filter( 'admin_footer_text', array( $this, 'admin_footer_text' ), 1 );
	}

	/**
	 * Add Plugin Support and Follow Message in the footer of Admin Pages.
	 *
	 * @access public
	 * @since 0.5.1
	 *
	 * @return string Shows version, forum link and LinkedIn Link.
	 */
	public function admin_footer_text() {
		$footer_text = sprintf(
			/* translators: 1: Plugin version, 2: Support forum link, 3: LinkedIn link. */
			esc_html__( 'Need help with Make Paths Relative %1$s? Find support in %2$s or connect with developer on %3$s', 'make-paths-relative' ),
			esc_html( MAKE_PATHS_RELATIVE_VERSION ),
			'<a href="' . esc_url( 'https://wordpress.org/support/plugin/make-paths-relative' ) . '" target="_blank">' . esc_html__( 'forums', 'make-paths-relative' ) . '</a>',
			'<a href="' . esc_url( 'https://www.linkedin.com/in/sami-ahmed-siddiqui/' ) . '" target="_blank">' . esc_html__( 'LinkedIn', 'make-paths-relative' ) . '</a>'
		);

		return $footer_text;
	}

	/**
	 * Plugin About, Contact and Settings Link on the Plugin Page under
	 * the Plugin Name.
	 *
	 * @access public
	 * @since 0.5.3
	 *
	 * @param array $links Contains the Plugin Basic Link (Activate/Deactivate/Delete).
	 *
	 * @return array $links Plugin Basic Links and added some customer link for Settings,
	 *                      Contact and About.
	 */
	public function settings_link( $links ) {
		$about_link    = '<a href="' . esc_url( admin_url( 'admin.php?page=make-paths-relative-about-plugins' ) ) . '" title="' . esc_attr__( 'About', 'make-paths-relative' ) . '">' . esc_html__( 'About', 'make-paths-relative' ) . '</a>';
		$contact_link  = '<a href="' . esc_url( 'https://www.linkedin.com/in/sami-ahmed-siddiqui/' ) . '" title="' . esc_attr__( 'Contact', 'make-paths-relative' ) . '">' . esc_html__( 'Contact', 'make-paths-relative' ) . '</a>';
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=make-paths-relative-settings' ) ) . '" title="' . esc_attr__( 'Settings', 'make-paths-relative' ) . '">' . esc_html__( 'Settings', 'make-paths-relative' ) . '</a>';

		array_unshift( $links, $settings_link );
		array_unshift( $links, $contact_link );
		array_unshift( $links, $about_link );

		return $links;
	}

	/**
	 * Add Privacy Policy about the Plugin.
	 *
	 * @access public
	 * @since 0.6
	 *
	 * @return void
	 */
	public function privacy_policy() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$privacy = esc_html__(
			'This plugin doesn\'t collects/store any user related information. To have any kind of further query please feel free to',
			'make-paths-relative'
		);

		$privacy = $privacy .
		' <a href="https://www.yasglobal.com/#request-form" target="_blank">' .
			esc_html__( 'contact us', 'make-paths-relative' ) .
		'</a>';

		wp_add_privacy_policy_content(
			'Make Paths Relative',
			wp_kses_post( wpautop( $privacy, false ) )
		);
	}
}
