<?php
/**
 * One role, read from its post and meta.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use WP_Post;

final class Role {

	public function __construct(
		public readonly int $id,
		public readonly int $parent,
		public readonly string $slug,
		public readonly string $employer,
		public readonly string $position,
		public readonly string $place,
		public readonly RoleKind $kind,
		public readonly string $start,
		public readonly string $end,
		public readonly string $content,
	) {}

	public static function from_post( WP_Post $post ): self {
		$meta = fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		return new self(
			$post->ID,
			$post->post_parent,
			$post->post_name,
			get_the_title( $post ),
			$meta( RolePostType::POSITION ),
			$meta( RolePostType::PLACE ),
			RoleKind::tryFrom( $meta( RolePostType::KIND ) ) ?? RoleKind::Code,
			$meta( RolePostType::START ),
			$meta( RolePostType::END ),
			$post->post_content,
		);
	}

	public function is_current(): bool {
		return '' === $this->end;
	}

	/** Dates such as "Feb 2020 – Dec 2024". */
	public function dates(): string {
		$end = $this->is_current() ? __( 'present', 'ericrees' ) : self::format( $this->end );
		return self::span( self::format( $this->start ), $end );
	}

	/**
	 * Years a group of roles covers, such as "2014 – 2019".
	 *
	 * @param non-empty-list<Role> $roles Roles, in any order.
	 */
	public static function years_of( array $roles ): string {
		$starts = array_map( fn( Role $role ) => substr( $role->start, 0, 4 ), $roles );
		$ends   = array_map( fn( Role $role ) => $role->is_current() ? '' : substr( $role->end, 0, 4 ), $roles );
		return self::span( min( $starts ), in_array( '', $ends, true ) ? __( 'now', 'ericrees' ) : max( $ends ) );
	}

	private static function span( string $from, string $to ): string {
		return $from === $to ? $from : "$from – $to";
	}

	private static function format( string $date ): string {
		return 4 === strlen( $date ) ? $date : date_i18n( 'M Y', (int) strtotime( $date . '-01' ) );
	}
}
