<?php
/**
 * Constants and third-party functions PHPStan can't discover on its own,
 * e.g. constants the plugin defines at runtime.
 *
 * @package Make Paths Relative
 */

define( 'MAKE_PATHS_RELATIVE_FILE', dirname( __DIR__ ) . '/make-paths-relative.php' );
define( 'MAKE_PATHS_RELATIVE_BASENAME', 'make-paths-relative/make-paths-relative.php' );
define( 'MAKE_PATHS_RELATIVE_PATH', dirname( __DIR__ ) . '/' );
define( 'MAKE_PATHS_RELATIVE_VERSION', '0.0.0' );
