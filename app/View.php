<?php
/**
 * Renders a file from views/ to a string. A child theme can override any view.
 *
 * @package ericrees
 */

namespace EricRees;

defined( 'ABSPATH' ) || exit;

final class View {

	/**
	 * @param string              $name View name, such as "blocks/work".
	 * @param array<string,mixed> $data Passed to the view as $args.
	 */
	public static function render( string $name, array $data = array() ): string {
		ob_start();
		get_template_part( "views/$name", null, $data );
		return trim( (string) ob_get_clean() );
	}

	/** Escaped HTML for a date range. Screen readers skip the dash, so they get the word "to". */
	public static function dates( string $dates ): string {
		$to = sprintf( '<span class="visually-hidden">%s </span>', esc_html__( 'to', 'ericrees' ) );
		return str_replace( ' – ', " – $to", esc_html( $dates ) );
	}
}
