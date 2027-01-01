<?php
/**
 * Year, or year and month. Anything else is saved as blank.
 *
 * @package ericrees
 */

namespace EricRees\Fields;

defined( 'ABSPATH' ) || exit;

final class DateField extends TextField {

	protected const PATTERN = '\d{4}(-(0[1-9]|1[0-2]))?';

	public static function is_valid( string $value ): bool {
		return 1 === preg_match( '/^' . self::PATTERN . '$/D', $value );
	}

	public function sanitize( string $value ): string {
		$value = parent::sanitize( $value );
		return self::is_valid( $value ) ? $value : '';
	}
}
