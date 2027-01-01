<?php
/**
 * Base for server-rendered blocks. WordPress 7.0+ registers them in the editor on
 * its own (supports.autoRegister), so they need no block JavaScript.
 *
 * @package ericrees
 */

namespace EricRees\Blocks;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;
use EricRees\View;

abstract class Block implements Service {

	/** Block name without the namespace. Also the name of its view in views/blocks/. */
	public const NAME = '';

	abstract protected function title(): string;

	/** @return array<string,mixed>|null Data for the view, or null to print nothing. */
	abstract protected function data(): ?array;

	public function register(): void {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	public function register_block(): void {
		register_block_type(
			'ericrees/' . static::NAME,
			array(
				'title'           => $this->title(),
				'description'     => __( 'Built from Roles or Projects in the admin menu.', 'ericrees' ),
				'category'        => 'theme',
				'icon'            => 'id',
				'render_callback' => array( $this, 'render' ),
				'supports'        => array(
					'autoRegister' => true,
					'html'         => false,
				),
			)
		);
	}

	public function render(): string {
		$data = $this->data();
		return null === $data ? '' : View::render( 'blocks/' . static::NAME, $data );
	}
}
