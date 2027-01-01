<?php
/**
 * Base for the theme's content types: registration, details box and saving.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;
use EricRees\Fields\Field;
use WP_Post;

abstract class PostType implements Service {

	/** Post type name. Changing it orphans existing entries. */
	public const SLUG = '';

	/** @return array<string,mixed> Labels, icon, supports and anything else for register_post_type(). */
	abstract protected function args(): array;

	/** @return Field[] Inputs in the details box. */
	abstract protected function fields(): array;

	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'save_post_' . static::SLUG, array( $this, 'save' ) );
	}

	public function register_post_type(): void {
		register_post_type(
			static::SLUG,
			$this->args() + array(
				'public'               => false,
				'show_ui'              => true,
				'show_in_rest'         => true,
				'register_meta_box_cb' => array( $this, 'add_details_box' ),
			)
		);
	}

	public function add_details_box(): void {
		add_meta_box( static::SLUG . '-details', __( 'Details', 'ericrees' ), array( $this, 'render_details_box' ), static::SLUG, 'side', 'high' );
	}

	public function render_details_box( WP_Post $post ): void {
		wp_nonce_field( static::SLUG, static::SLUG . '_nonce' );
		foreach ( $this->fields() as $field ) {
			$field->render( $post->ID );
		}
	}

	public function save( int $post_id ): void {
		$nonce = sanitize_text_field( wp_unslash( $_POST[ static::SLUG . '_nonce' ] ?? '' ) );
		if ( ! wp_verify_nonce( $nonce, static::SLUG ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( $this->fields() as $field ) {
			$value = $_POST[ $field->key ] ?? ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- The field sanitizes it below.
			update_post_meta( $post_id, $field->key, wp_slash( $field->sanitize( is_string( $value ) ? wp_unslash( $value ) : '' ) ) );
		}
	}
}
