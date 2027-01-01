<?php
/**
 * Work history: full entries for development roles, one line each for marketing.
 *
 * @package ericrees
 */

namespace EricRees\Blocks;

defined( 'ABSPATH' ) || exit;

use EricRees\Content\Role;
use EricRees\Content\RoleKind;
use EricRees\Content\RoleRepository;

final class Work extends Block {

	public const NAME = 'work';

	public function __construct( private readonly RoleRepository $roles ) {}

	protected function title(): string {
		return __( 'Work history', 'ericrees' );
	}

	protected function data(): ?array {
		$jobs = array_map(
			fn( Role $role ) => array(
				'role'    => $role,
				'clients' => $this->roles->clients_of( $role ),
			),
			$this->roles->top_level( RoleKind::Code )
		);
		$marketing = $this->roles->top_level( RoleKind::Words );
		return $jobs || $marketing ? compact( 'jobs', 'marketing' ) : null;
	}
}
