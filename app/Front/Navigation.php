<?php
/**
 * Section links, read from the page's own headings.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Blocks\Projects;
use EricRees\Content\ProjectRepository;
use WP_HTML_Tag_Processor;

final class Navigation {

	public function __construct( private readonly ProjectRepository $projects ) {}

	/** @return array<string,string> Anchor => label, in page order. */
	public function sections( string $content ): array {
		return $this->collect( parse_blocks( $content ) );
	}

	/**
	 * Every level 2 heading with an HTML anchor, plus Projects when there are any.
	 *
	 * @param array<int,array<string,mixed>> $blocks Parsed blocks.
	 * @return array<string,string>
	 */
	private function collect( array $blocks ): array {
		$sections = array();
		foreach ( $blocks as $block ) {
			if ( 'ericrees/' . Projects::NAME === $block['blockName'] && $this->projects->all() ) {
				$sections[ Projects::ANCHOR ] = __( 'Projects', 'ericrees' );
			} elseif ( 'core/heading' === $block['blockName'] ) {
				$sections += $this->heading( $block['innerHTML'] );
			}
			$sections += $this->collect( $block['innerBlocks'] );
		}
		return $sections;
	}

	/** @return array<string,string> */
	private function heading( string $html ): array {
		$tag = new WP_HTML_Tag_Processor( $html );
		$id  = $tag->next_tag( 'h2' ) ? $tag->get_attribute( 'id' ) : null;
		return is_string( $id ) && '' !== $id ? array( $id => trim( wp_strip_all_tags( $html ) ) ) : array();
	}
}
