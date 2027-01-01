<?php
/**
 * Published projects, by Order and then newest first.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

/** @extends Repository<Project> */
final class ProjectRepository extends Repository {

	protected function query(): array {
		return array(
			'post_type' => ProjectPostType::SLUG,
			'orderby'   => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		);
	}

	protected function hydrate( array $posts ): array {
		return array_values( array_map( array( Project::class, 'from_post' ), $posts ) );
	}
}
