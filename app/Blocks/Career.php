<?php
/**
 * Career summary: one stage per kind of role, newest stage first. Only the stages
 * carry years, so the length of each job isn't on show.
 *
 * @package ericrees
 */

namespace EricRees\Blocks;

defined( 'ABSPATH' ) || exit;

use EricRees\Content\Role;
use EricRees\Content\RoleKind;
use EricRees\Content\RoleRepository;

final class Career extends Block {

	public const NAME = 'career';

	public function __construct( private readonly RoleRepository $roles ) {}

	/** Pages saved with version 1.2 or older hold this block under its first name. */
	private const OLD_NAME = 'ericrees/timeline';

	public function register_block(): void {
		parent::register_block();
		register_block_type(
			self::OLD_NAME,
			array(
				'title'           => $this->title(),
				'render_callback' => array( $this, 'render' ),
				'supports'        => array(
					'autoRegister' => true,
					'inserter'     => false,
				),
			)
		);
	}

	protected function title(): string {
		return __( 'Career summary', 'ericrees' );
	}

	protected function data(): ?array {
		$stages = array();
		foreach ( RoleKind::cases() as $kind ) {
			$roles = $this->roles->top_level( $kind );
			if ( $roles ) {
				$stages[] = array(
					'kind'  => $kind,
					'years' => Role::years_of( $roles ),
					'roles' => $roles,
				);
			}
		}
		usort( $stages, fn( $a, $b ) => $this->last_month( $b['roles'] ) <=> $this->last_month( $a['roles'] ) );
		return $stages ? compact( 'stages' ) : null;
	}

	/**
	 * The month a stage ended, for sorting. A bare year counts as its December.
	 *
	 * @param non-empty-list<Role> $roles Roles in one stage.
	 */
	private function last_month( array $roles ): string {
		return max( array_map( fn( Role $role ) => $role->is_current() ? '9999-12' : substr( $role->end . '-12', 0, 7 ), $roles ) );
	}
}
