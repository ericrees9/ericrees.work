<?php
/**
 * Loads one content type once per request.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use WP_Post;

/** @template T of object */
abstract class Repository {

	/** @var list<T>|null */
	private ?array $items = null;

	/** @return array<string,mixed> Arguments for get_posts(), including post_type. */
	abstract protected function query(): array;

	/**
	 * Turn posts into the objects the theme uses, in display order.
	 *
	 * @param WP_Post[] $posts Published posts.
	 * @return list<T>
	 */
	abstract protected function hydrate( array $posts ): array;

	/** @return list<T> */
	public function all(): array {
		return $this->items ??= $this->hydrate(
			get_posts(
				$this->query() + array(
					'posts_per_page'         => 100,
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
				)
			)
		);
	}
}
