<?php
/**
 * Tests for removing the domain from the body content.
 *
 * @package Make Paths Relative
 */

/**
 * Body content tests.
 */
class Test_Frontend extends WP_UnitTestCase {

	/**
	 * Enables domain removal from the body for the test site's domain.
	 */
	public function set_up() {
		parent::set_up();

		update_option(
			'make_paths_relative_settings',
			array(
				'internal_domains' => array( 'example.org' ),
				'sources'          => array(
					'remove_domain' => array( 'body' => 1 ),
				),
			)
		);
	}

	/**
	 * Wraps the given markup in a minimal page.
	 *
	 * @param string $body Body markup.
	 *
	 * @return string
	 */
	private function page( $body ) {
		return "<!DOCTYPE html>\n<html><head><title>Test</title></head><body>{$body}</body></html>";
	}

	/**
	 * Internal URLs in the body become relative.
	 */
	public function test_removes_internal_domain_from_body() {
		$frontend = new Make_Paths_Relative_Frontend();

		$this->assertSame(
			$this->page( '<a href="/cart/">Cart</a>' ),
			$frontend->remove_domain_from_body( $this->page( '<a href="http://example.org/cart/">Cart</a>' ) )
		);
	}

	/**
	 * A line starting with a digit, `$1` and a literal `\n` before a digit are
	 * left as they are (issue #16).
	 */
	public function test_keeps_digits_dollars_and_backslashes() {
		$frontend = new Make_Paths_Relative_Frontend();
		$text     = "\n5 days package\n\$1 off \\n2 \\\\3";

		$this->assertSame(
			$this->page( $text . '<a href="/cart/">Cart</a>' ),
			$frontend->remove_domain_from_body( $this->page( $text . '<a href="http://example.org/cart/">Cart</a>' ) )
		);
	}

	/**
	 * Other domains, and domains inside longer hostnames, are kept.
	 */
	public function test_keeps_external_domains() {
		$frontend = new Make_Paths_Relative_Frontend();
		$body     = '<a href="https://example.org.other.com/">A</a><a href="https://wordpress.org/">B</a>';

		$this->assertSame( $this->page( $body ), $frontend->remove_domain_from_body( $this->page( $body ) ) );
	}
}
