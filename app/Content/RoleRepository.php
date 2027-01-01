<?php
/**
 * Published roles, newest first. Roles without a valid start date are skipped.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use EricRees\Fields\DateField;

/** @extends Repository<Role> */
final class RoleRepository extends Repository {

	protected function query(): array {
		return array( 'post_type' => RolePostType::SLUG );
	}

	protected function hydrate( array $posts ): array {
		$roles = array_filter( array_map( array( Role::class, 'from_post' ), $posts ), fn( Role $role ) => DateField::is_valid( $role->start ) );
		// When two start together, the one that ended later leads.
		usort( $roles, fn( Role $a, Role $b ) => array( $b->start, $b->end ?: '9999' ) <=> array( $a->start, $a->end ?: '9999' ) );
		return $roles;
	}

	/**
	 * Roles that aren't clients of another role, optionally of one kind.
	 *
	 * @return list<Role>
	 */
	public function top_level( ?RoleKind $kind = null ): array {
		return array_values( array_filter( $this->all(), fn( Role $role ) => ! $role->parent && ( ! $kind || $kind === $role->kind ) ) );
	}

	/** @return list<Role> */
	public function clients_of( Role $parent ): array {
		return array_values( array_filter( $this->all(), fn( Role $role ) => $role->parent === $parent->id ) );
	}

	/** The newest development role without an end date. */
	public function current(): ?Role {
		foreach ( $this->top_level( RoleKind::Code ) as $role ) {
			if ( $role->is_current() ) {
				return $role;
			}
		}
		return null;
	}
}
