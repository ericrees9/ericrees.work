<?php
/**
 * Removes core output a one-page site has no use for.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;

final class Cleanup implements Service {

	/** Callback => priority, all on wp_head. */
	private const HEAD = array(
		'print_emoji_detection_script' => 7,
		'wp_generator' => 10,
		'rsd_link' => 10,
		'wp_shortlink_wp_head' => 10,
		'feed_links' => 2,
		'feed_links_extra' => 3,
		'rest_output_link_wp_head' => 10,
		'wp_oembed_add_discovery_links' => 10,
	);

	/** The theme styles the few blocks it uses, so the stock block CSS goes too. */
	private const STYLES = array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' );

	public function register(): void {
		add_action( 'init', array( $this, 'trim_head' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_styles' ), 100 );
		add_filter( 'wp_speculation_rules_configuration', '__return_null' );
		add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
		add_filter( 'should_load_separate_core_block_assets', '__return_false' );
	}

	public function trim_head(): void {
		foreach ( self::HEAD as $callback => $priority ) {
			remove_action( 'wp_head', $callback, $priority );
		}
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	}

	public function dequeue_styles(): void {
		array_map( 'wp_dequeue_style', self::STYLES );
	}
}
