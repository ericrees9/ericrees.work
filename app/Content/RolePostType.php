<?php
/**
 * Roles: one entry per job, client or course. The title is the employer and the
 * editor holds the detail. A client is a role whose parent is the freelance role.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use EricRees\Fields\DateField;
use EricRees\Fields\SelectField;
use EricRees\Fields\TextField;

final class RolePostType extends PostType {

	public const SLUG     = 'rees_role';
	public const POSITION = 'rees_position';
	public const PLACE    = 'rees_place';
	public const START    = 'rees_start';
	public const END      = 'rees_end';
	public const KIND     = 'rees_kind';

	protected function args(): array {
		return array(
			'labels'       => array(
				'name'          => __( 'Roles', 'ericrees' ),
				'singular_name' => __( 'Role', 'ericrees' ),
				'add_new_item'  => __( 'Add role', 'ericrees' ),
				'edit_item'     => __( 'Edit role', 'ericrees' ),
			),
			'hierarchical' => true,
			'menu_icon'    => 'dashicons-id',
			'supports'     => array( 'title', 'editor', 'page-attributes', 'revisions' ),
		);
	}

	protected function fields(): array {
		return array(
			new TextField( self::POSITION, __( 'Job title', 'ericrees' ) ),
			new TextField( self::PLACE, __( 'Company or location line', 'ericrees' ) ),
			new DateField( self::START, __( 'Start (YYYY-MM, or YYYY)', 'ericrees' ) ),
			new DateField( self::END, __( 'End (blank means present)', 'ericrees' ) ),
			new SelectField( self::KIND, __( 'Kind', 'ericrees' ), RoleKind::options() ),
		);
	}
}
