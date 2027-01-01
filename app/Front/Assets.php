<?php
/**
 * Fonts, inline CSS and JavaScript, and the favicon.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;

final class Assets implements Service {

	private const SCRIPT = 'build/theme.js';

	/** File name in fonts/ => @font-face descriptors. Preloaded in this order. */
	private const FONTS = array(
		'besley-stretch'    => 'font-family:"Besley Stretch";font-display:block',
		'besley'            => 'font-family:Besley;font-weight:500 800;font-display:swap',
		'schibsted-grotesk' => 'font-family:"Schibsted Grotesk";font-weight:400 700;font-display:swap',
	);

	private const ICON = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path fill="#4b5239" d="M0 0h16v16H0z"/><path fill="#eceae1" d="M3 3h10v2H3zM3 7h10v1H3zM3 10h10v1H3zM3 13h6v1H3z"/></svg>';

	public function register(): void {
		add_action( 'wp_head', array( $this, 'print_styles' ), 5 );
		add_action( 'wp_head', array( $this, 'print_icon' ), 5 );
	}

	public function print_styles(): void {
		$css = '';
		foreach ( self::FONTS as $file => $descriptors ) {
			$url = esc_url( get_theme_file_uri( "fonts/$file.woff2" ) );
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", $url ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped above.
			$css .= sprintf( '@font-face{%s;src:url("%s") format("woff2")}', $descriptors, $url );
		}
		$css .= self::read( 'build/theme.css' );
		echo "<style>$css</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- Compiled theme stylesheet.
	}

	public function print_icon(): void {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="data:image/svg+xml,%s">' . "\n", rawurlencode( self::ICON ) );
		}
	}

	/** Print the bundled script. Call it right after the masthead it works on. */
	public static function print_script(): void {
		wp_print_inline_script_tag( self::read( self::SCRIPT ) );
	}

	/** Size of that script in kilobytes. */
	public static function script_size(): float {
		return strlen( self::read( self::SCRIPT ) ) / 1000;
	}

	private static function read( string $file ): string {
		return (string) file_get_contents( get_theme_file_path( $file ) );
	}
}
