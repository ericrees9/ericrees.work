<?php
/**
 * Prints email addresses as HTML entities so simple scrapers miss them.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;

final class EmailObfuscator implements Service {

	private const EMAIL = '/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/';

	public function register(): void {
		add_filter( 'the_content', array( $this, 'obfuscate' ), 99 );
	}

	public function obfuscate( string $html ): string {
		return (string) preg_replace_callback( self::EMAIL, fn( $found ) => antispambot( $found[0] ), $html );
	}
}
