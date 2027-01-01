<?php
/**
 * Loads the theme's classes and starts it. The code lives in app/, one class
 * per file, under the EricRees namespace; the markup lives in views/.
 *
 * @package ericrees
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class_name ): void {
		if ( str_starts_with( $class_name, 'EricRees\\' ) ) {
			$file = __DIR__ . '/app/' . strtr( substr( $class_name, 9 ), '\\', '/' ) . '.php';
			if ( is_file( $file ) ) {
				require $file;
			}
		}
	}
);

EricRees\Theme::instance()->boot();
