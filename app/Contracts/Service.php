<?php
/**
 * Anything that hooks into WordPress.
 *
 * @package ericrees
 */

namespace EricRees\Contracts;

defined( 'ABSPATH' ) || exit;

interface Service {

	/** Add this service's actions and filters. */
	public function register(): void;
}
