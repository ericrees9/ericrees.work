<?php
/**
 * Dropdown. An unknown value falls back to the first option.
 *
 * @package ericrees
 */

namespace EricRees\Fields;

defined( 'ABSPATH' ) || exit;

final class SelectField extends Field {

	/**
	 * @param string               $key     Meta key.
	 * @param string               $label   Label.
	 * @param array<string,string> $options Value => label.
	 */
	public function __construct( string $key, string $label, private readonly array $options ) {
		parent::__construct( $key, $label );
	}

	public function sanitize( string $value ): string {
		return isset( $this->options[ $value ] ) ? $value : (string) array_key_first( $this->options );
	}

	protected function input( string $value ): void {
		printf( '<select class="widefat" id="%1$s" name="%1$s">', esc_attr( $this->key ) );
		foreach ( $this->options as $option => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $label ) );
		}
		echo '</select>';
	}
}
