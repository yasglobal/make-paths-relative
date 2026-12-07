<?php
/**
 * Make Paths Relative Frontend.
 *
 * @package MakePathsRelative
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Class that actually make the URLs relative.
 */
final class Make_Paths_Relative_Frontend {
	/**
	 * Internal doamins (If exist) otherwise WordPress default `site_url()`.
	 *
	 * @var array
	 */
	private $internal_domains = array();

	/**
	 * Sources from where domain needs to be removed.
	 *
	 * @var array
	 */
	private $remove_domain = array();

	/**
	 * Class constructor.
	 */
	public function __construct() {
		if ( is_admin() ) {
			return;
		}

		$make_relative_paths = get_option( 'make_paths_relative_settings' );
		if ( ! is_array( $make_relative_paths ) ) {
			$make_relative_paths = array();
		}

		if ( isset( $make_relative_paths['internal_domains'] )
			&& is_array( $make_relative_paths['internal_domains'] )
		) {
			$this->internal_domains = array_values(
				array_filter( $make_relative_paths['internal_domains'], 'is_string' )
			);
		}

		if ( empty( $this->internal_domains ) ) {
			$host_name = preg_replace( '/^(https?:)?\/\//i', '', site_url() );
			$host_name = rtrim( $host_name, '/' );

			$this->internal_domains = array( $host_name );
		}

		if ( isset( $make_relative_paths['sources'], $make_relative_paths['sources']['remove_domain'] ) ) {
			$remove_domain_sources = $make_relative_paths['sources']['remove_domain'];
			if ( isset( $remove_domain_sources['body'] )
				&& 1 === (int) $remove_domain_sources['body']
			) {
				$this->remove_domain[] = 'body';

				add_action( 'init', array( $this, 'init_html' ), 1 );
				add_action( 'shutdown', array( $this, 'shutdown_html' ), 999999 );
			}

			if ( isset( $remove_domain_sources['scripts'] )
				&& 1 === (int) $remove_domain_sources['scripts']
			) {
				$this->remove_domain[] = 'scripts';

				add_filter(
					'script_loader_src',
					array( $this, 'relative_scripts_styles' ),
					999999
				);
			}

			if ( isset( $remove_domain_sources['stylesheets'] )
				&& 1 === (int) $remove_domain_sources['stylesheets']
			) {
				$this->remove_domain[] = 'stylesheets';

				add_filter(
					'style_loader_src',
					array( $this, 'relative_scripts_styles' ),
					999999
				);
			}

			if ( ( isset( $remove_domain_sources['scripts'] )
				&& 1 === (int) $remove_domain_sources['scripts']
				) ||
				( isset( $remove_domain_sources['stylesheets'] )
				&& 1 === (int) $remove_domain_sources['stylesheets'] )
			) {
				add_filter(
					'stylesheet_directory_uri',
					array( $this, 'relative_scripts_styles' ),
					999999
				);
			}
		}
	}

	/**
	 * Build the regular expressions used to remove an internal domain.
	 *
	 * The match is anchored on both sides so that only a real URL prefix gets
	 * removed:
	 *  - It must not be preceded by a scheme/hostname character, so a value such
	 *    as `java//example.com/...` is left untouched.
	 *  - It must be followed by a URL delimiter (`/`, `\`, `?`, `#`, a quote,
	 *    etc.) or the end of the string. The delimiter itself is kept, so the
	 *    resulting value always starts with a character that cannot be part of
	 *    a URL scheme. This prevents payloads like
	 *    `http://example.comjavascript:alert(1)` from being turned into
	 *    `javascript:alert(1)`.
	 *
	 * @access private
	 * @since 2.1.1
	 *
	 * @param string $internal_domain Internal domain (without scheme).
	 *
	 * @return array Regular expressions for plain and JSON-escaped URLs.
	 */
	private function get_domain_patterns( $internal_domain ) {
		$before = '(?<![a-z0-9+.\-:\/\\\\])';
		$after  = '(?=[\/\\\\?#"\'),<]|&quot;|&#0*39;|&#x0*27;|$)';

		$plain   = preg_quote( $internal_domain, '/' );
		$escaped = preg_quote( str_replace( '/', '\/', $internal_domain ), '/' );

		return array(
			'/' . $before . '(?:https?:)?\/\/' . $plain . $after . '/i',
			'/' . $before . '(?:https?:)?\\\\\/\\\\\/' . $escaped . $after . '/i',
		);
	}

	/**
	 * Remove internal domains from the given content.
	 *
	 * @access private
	 * @since 2.1.1
	 *
	 * @param string $content Content from where domains needs to be removed.
	 *
	 * @return string
	 */
	private function remove_internal_domains( $content ) {
		if ( ! is_string( $content ) || '' === $content ) {
			return $content;
		}

		foreach ( $this->internal_domains as $internal_domain ) {
			if ( ! is_string( $internal_domain ) || '' === $internal_domain ) {
				continue;
			}

			$replaced = preg_replace(
				$this->get_domain_patterns( $internal_domain ),
				'',
				$content
			);

			// Keep the original content if the regex fails (e.g. backtrack limit).
			if ( null !== $replaced ) {
				$content = $replaced;
			}
		}

		return $content;
	}

	/**
	 * Remove domain from the scripts and stylesheets.
	 *
	 * @access public
	 * @since 0.2
	 *
	 * @param string $src The source URL of the enqueued style.
	 *
	 * @return string
	 */
	public function relative_scripts_styles( $src ) {
		// Don't do anything if the current query is for a feed.
		if ( is_feed() ) {
			return $src;
		}

		// Don't do anything if the Product export action exists.
		if ( has_action( 'wp_ajax_woocommerce_do_ajax_product_export' ) ) {
			return $src;
		}

		return $this->remove_internal_domains( $src );
	}

	/**
	 * Enable Output buffering and attach the function on WordPress init.
	 */
	public function init_html() {
		ob_start( array( $this, 'remove_domain_from_body' ) );
	}

	/**
	 * Simplifies a path by removing the web address to make it usable within the
	 * local system.
	 *
	 * @param string $buffer Contents of the output buffer.
	 *
	 * @return string
	 */
	public function remove_domain_from_body( $buffer ) {
		if ( empty( $this->internal_domains ) || ! is_string( $buffer ) ) {
			return $buffer;
		}

		// Fetch body content along with its position in the buffer.
		if ( ! preg_match( '/<body\b[^>]*>(.*)<\/body>/is', $buffer, $matches, PREG_OFFSET_CAPTURE ) ) {
			return $buffer;
		}

		$body_content = $matches[1][0];
		$body_offset  = $matches[1][1];

		// Return same buffer if unable to fetch body content.
		if ( '' === $body_content ) {
			return $buffer;
		}

		$relative_body = $this->remove_internal_domains( $body_content );
		if ( $relative_body === $body_content ) {
			return $buffer;
		}

		// Replace body content with the content from internal domains are removed.
		return substr_replace( $buffer, $relative_body, $body_offset, strlen( $body_content ) );
	}

	/**
	 * Send and turn off the buffering on WordPress shutdown hook.
	 */
	public function shutdown_html() {
		if ( ob_get_length() ) {
			ob_end_flush();
		}
	}
}
