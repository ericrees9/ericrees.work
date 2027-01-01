<?php
/**
 * One input in a details box: how it renders and how it is sanitized.
 *
 * @package ericrees
 */

namespace EricRees\Fields;

defined( 'ABSPATH' ) || exit;

abstract class Field {

	public function __construct(
		public readonly string $key,
		public readonly string $label,
	) {}

	/** Print the input. */
	abstract protected function input( string $value ): void;

	/** Clean a submitted value before it is saved. */
	public function sanitize( string $value ): string {
		return sanitize_text_field( $value );
	}

	public function render( int $post_id ): void {
		printf( '<p><label for="%s">%s</label><br>', esc_attr( $this->key ), esc_html( $this->label ) );
		$this->input( (string) get_post_meta( $post_id, $this->key, true ) );
		echo '</p>';
	}
}
