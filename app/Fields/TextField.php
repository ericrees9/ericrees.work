<?php
/**
 * Single line of text.
 *
 * @package ericrees
 */

namespace EricRees\Fields;

defined( 'ABSPATH' ) || exit;

class TextField extends Field {

	protected const TYPE    = 'text';
	protected const PATTERN = '';

	protected function input( string $value ): void {
		printf(
			'<input class="widefat" type="%1$s" id="%2$s" name="%2$s" value="%3$s"%4$s>',
			esc_attr( static::TYPE ),
			esc_attr( $this->key ),
			esc_attr( $value ),
			static::PATTERN ? ' pattern="' . esc_attr( static::PATTERN ) . '"' : ''
		);
	}
}
