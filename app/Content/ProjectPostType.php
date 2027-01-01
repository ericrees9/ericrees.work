<?php
/**
 * Projects: work worth calling out on its own. The section and its menu link stay
 * hidden until one is published, and the lowest Order runs as the lead story.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

use EricRees\Fields\TextField;
use EricRees\Fields\UrlField;

final class ProjectPostType extends PostType {

	public const SLUG       = 'rees_project';
	public const IMAGE_SIZE = 'rees-project';
	public const CLIENT     = 'rees_client';
	public const YEAR       = 'rees_year';
	public const LINK       = 'rees_link';

	protected function args(): array {
		return array(
			'labels'    => array(
				'name'          => __( 'Projects', 'ericrees' ),
				'singular_name' => __( 'Project', 'ericrees' ),
				'add_new_item'  => __( 'Add project', 'ericrees' ),
				'edit_item'     => __( 'Edit project', 'ericrees' ),
			),
			'menu_icon' => 'dashicons-portfolio',
			'supports'  => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
		);
	}

	protected function fields(): array {
		return array(
			new TextField( self::CLIENT, __( 'Client or employer', 'ericrees' ) ),
			new TextField( self::YEAR, __( 'Year', 'ericrees' ) ),
			new UrlField( self::LINK, __( 'Link (optional)', 'ericrees' ) ),
		);
	}
}
