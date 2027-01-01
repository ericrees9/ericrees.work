<?php
/**
 * Theme supports, and the front page after activation or import.
 *
 * @package ericrees
 */

namespace EricRees;

defined( 'ABSPATH' ) || exit;

use EricRees\Content\ProjectPostType;
use EricRees\Contracts\Service;

final class Setup implements Service {

	private const HOME_SLUG = 'home';
	private const TAGLINE   = 'Web developer, Indianapolis';

	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'add_supports' ) );
		add_action( 'after_switch_theme', array( $this, 'set_front_page' ) );
		add_action( 'import_end', array( $this, 'set_front_page' ) );
	}

	public function add_supports(): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'style', 'script' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'build/theme.css', 'editor.css' ) );
		add_theme_support( 'post-thumbnails', array( ProjectPostType::SLUG ) );
		add_image_size( ProjectPostType::IMAGE_SIZE, 1200, 800, true );
		add_post_type_support( 'page', 'excerpt' );
	}

	/**
	 * Fill in a blank tagline, and use the "home" page as the front page unless
	 * one is already set.
	 */
	public function set_front_page(): void {
		if ( '' === get_option( 'blogdescription' ) ) {
			update_option( 'blogdescription', self::TAGLINE );
		}
		if ( get_option( 'page_on_front' ) ) {
			return;
		}
		$home = get_page_by_path( self::HOME_SLUG );
		if ( $home && 'publish' === $home->post_status ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
		}
	}
}
