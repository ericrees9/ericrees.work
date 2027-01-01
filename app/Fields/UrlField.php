<?php
/**
 * Web address.
 *
 * @package ericrees
 */

namespace EricRees\Fields;

defined( 'ABSPATH' ) || exit;

final class UrlField extends TextField {

	protected const TYPE = 'url';

	public function sanitize( string $value ): string {
		return esc_url_raw( $value );
	}
}
