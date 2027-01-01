<?php
/**
 * One project, read from its post and meta.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use WP_Post;

final class Project {

	public function __construct(
		public readonly int $id,
		public readonly string $slug,
		public readonly string $title,
		public readonly string $client,
		public readonly string $year,
		public readonly string $link,
		public readonly string $content,
	) {}

	public static function from_post( WP_Post $post ): self {
		$meta = fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		return new self(
			$post->ID,
			$post->post_name,
			get_the_title( $post ),
			$meta( ProjectPostType::CLIENT ),
			$meta( ProjectPostType::YEAR ),
			$meta( ProjectPostType::LINK ),
			$post->post_content,
		);
	}

	public function byline(): string {
		return implode( ', ', array_filter( array( $this->client, $this->year ) ) );
	}
}
