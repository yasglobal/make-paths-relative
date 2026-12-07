<?php
/**
 * Make Paths Relative Settings.
 *
 * @package MakePathsRelative
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Make Paths Relative Settings page content.
 */
class Make_Paths_Relative_Settings {
	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->settings_page();
	}

	/**
	 * Save make paths relative Settings.
	 *
	 * @access private
	 * @since 2.0.0
	 */
	private function save_settings() {
		if ( ! isset( $_POST['submit'] ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		check_admin_referer(
			'make-paths-relative-settings_' . get_current_user_id(),
			'_make_paths_relative_settings_nonce'
		);

		$mps_settings = array(
			'internal_domains' => array(),
			'sources'          => array(
				'remove_domain' => array(
					'body'        => 0,
					'scripts'     => 0,
					'stylesheets' => 0,
				),
			),
		);

		$internal_domains = '';
		if ( isset( $_POST['internal_domains'] ) ) {
			$internal_domains = sanitize_textarea_field( wp_unslash( $_POST['internal_domains'] ) );
		}

		foreach ( explode( "\n", $internal_domains ) as $domain ) {
			$domain = trim( $domain );
			$domain = preg_replace( '/^(https?:)?\/\//i', '', $domain );
			$domain = rtrim( $domain, '/' );

			// Only allow a hostname with an optional port and path.
			if ( '' === $domain
				|| ! preg_match( '/^[a-z0-9.\-]+(:\d+)?(\/[a-z0-9.\-_~%\/]*)?$/i', $domain )
			) {
				continue;
			}

			if ( ! in_array( $domain, $mps_settings['internal_domains'], true ) ) {
				$mps_settings['internal_domains'][] = $domain;
			}
		}

		if ( isset( $_POST['body_content'] ) && 1 === absint( $_POST['body_content'] ) ) {
			$mps_settings['sources']['remove_domain']['body'] = 1;
		}

		if ( isset( $_POST['scripts_source'] ) && 1 === absint( $_POST['scripts_source'] ) ) {
			$mps_settings['sources']['remove_domain']['scripts'] = 1;
		}

		if ( isset( $_POST['styles_source'] ) && 1 === absint( $_POST['styles_source'] ) ) {
			$mps_settings['sources']['remove_domain']['stylesheets'] = 1;
		}

		update_option( 'make_paths_relative_settings', $mps_settings, false );

		// Remove Deprecated settings if exists.
		if ( get_option( 'make_paths_relative' ) ) {
			delete_option( 'make_paths_relative' );
			delete_option( 'make_paths_relative_exclude' );
		}
	}

	/**
	 * Settings Page by which Admin can change/choose the appropriate settings
	 * according to their need.
	 *
	 * @access private
	 * @since 2.0.0
	 */
	private function settings_page() {
		$this->save_settings();

		$body_enabled     = false;
		$get_mps_settings = get_option( 'make_paths_relative_settings' );
		$internal_domains = array();
		$scripts_enabled  = false;
		$styles_enabled   = false;
		$user_id          = get_current_user_id();

		if ( is_array( $get_mps_settings ) ) {
			if ( isset( $get_mps_settings['internal_domains'] ) ) {
				$internal_domains = $get_mps_settings['internal_domains'];
			}

			if ( isset( $get_mps_settings['sources'], $get_mps_settings['sources']['remove_domain'] ) ) {
				$remove_domain_sources = $get_mps_settings['sources']['remove_domain'];
				if ( isset( $remove_domain_sources['body'] )
					&& 1 === (int) $remove_domain_sources['body']
				) {
					$body_enabled = true;
				}

				if ( isset( $remove_domain_sources['scripts'] )
					&& 1 === (int) $remove_domain_sources['scripts']
				) {
					$scripts_enabled = true;
				}

				if ( isset( $remove_domain_sources['stylesheets'] )
					&& 1 === (int) $remove_domain_sources['stylesheets']
				) {
					$styles_enabled = true;
				}
			}
		}
		?>

		<div class="wrap">
			<h2><?php esc_html_e( 'Make Paths Relative', 'make-paths-relative' ); ?></h2>
			<div>
				<?php esc_html_e( 'Mark the paths/URLs that should be treated as internal links.', 'make-paths-relative' ); ?>
			</div>
			<form enctype="multipart/form-data" action="" method="POST" id="make-paths-relative">
				<?php
				wp_nonce_field(
					'make-paths-relative-settings_' . $user_id,
					'_make_paths_relative_settings_nonce',
					true
				);
				?>
				<table class="make-paths-relative">
					<caption>
						<?php esc_html_e( 'Define Site Addresses', 'make-paths-relative' ); ?>
					</caption>
					<tbody>
						<tr>
							<td>
								<textarea id="internal_domains" name="internal_domains" placeholder="<?php esc_attr_e( 'List internal domain names, one per line, excluding the http or https prefix.', 'make-paths-relative' ); ?>" rows="10" cols="100"><?php echo esc_textarea( implode( "\n", $internal_domains ) ); ?></textarea>
								<div><?php esc_html_e( 'Leave the field blank to use the website\'s main address. Otherwise, enter each address on a separate line.', 'make-paths-relative' ); ?></div>
							</td>
						</tr>
					</tbody>
				</table>

				<table class="make-paths-relative">
					<caption>
						<?php esc_html_e( 'Make Paths Relative', 'make-paths-relative' ); ?>
					</caption>
					<tbody>
						<tr>
							<td>
								<input type="checkbox" id="body_content" name="body_content" value="1" <?php checked( $body_enabled ); ?> />
								<label for="body_content">
									<?php esc_html_e( 'Body Content', 'make-paths-relative' ); ?>
									<small><?php esc_html_e( 'Includes images, links, inline style, script, etc. which comes under <body> tag.', 'make-paths-relative' ); ?></small>
								</label>
							</td>
						</tr>
						<tr>
							<td>
								<input type="checkbox" id="scripts_source" name="scripts_source" value="1" <?php checked( $scripts_enabled ); ?> />
								<label for="scripts_source">
									<?php esc_html_e( 'Script(s) under head tag', 'make-paths-relative' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<td>
								<input type="checkbox" id="styles_source" name="styles_source" value="1" <?php checked( $styles_enabled ); ?> />
								<label for="styles_source">
									<?php esc_html_e( 'Stylesheet(s) under head tag', 'make-paths-relative' ); ?>
								</label>
							</td>
						</tr>
					</tbody>
				</table>

				<p class="submit">
					<input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e( 'Save Changes', 'make-paths-relative' ); ?>" />
				</p>
			</form>
		</div>
		<?php
	}
}
