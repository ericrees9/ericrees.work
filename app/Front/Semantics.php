<?php
/**
 * Adds the ARIA roles that CSS takes away. Safari stops announcing a list once its
 * bullets are removed, and browsers treat a table laid out as a grid as plain text.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;
use WP_HTML_Tag_Processor;

final class Semantics implements Service {

	public function register(): void {
		// After blocks render (9), before email addresses are encoded (99).
		add_filter( 'the_content', array( $this, 'add_roles' ), 20 );
	}

	/**
	 * Lists stay lists and tables stay tables. Each table is named by the heading
	 * above it, and the first cell of each body row is that row's header.
	 */
	public function add_roles( string $html ): string {
		$tag     = new WP_HTML_Tag_Processor( $html );
		$heading = null;
		$in_head = false;
		$first   = false;
		while ( $tag->next_tag() ) {
			switch ( $tag->get_tag() ) {
				case 'H2':
				case 'H3':
				case 'H4':
					$heading = $tag->get_attribute( 'id' );
					break;
				case 'UL':
				case 'OL':
					$this->set( $tag, 'role', 'list' );
					break;
				case 'TABLE':
					$this->set( $tag, 'role', 'table' );
					if ( is_string( $heading ) && '' !== $heading && null === $tag->get_attribute( 'aria-label' ) ) {
						$this->set( $tag, 'aria-labelledby', $heading );
					}
					break;
				case 'THEAD':
				case 'TBODY':
				case 'TFOOT':
					$in_head = 'THEAD' === $tag->get_tag();
					$this->set( $tag, 'role', 'rowgroup' );
					break;
				case 'TR':
					$first = true;
					$this->set( $tag, 'role', 'row' );
					break;
				case 'TH':
				case 'TD':
					$body_role = $first ? 'rowheader' : 'cell';
					$this->set( $tag, 'role', $in_head ? 'columnheader' : $body_role );
					$first = false;
					break;
			}
		}
		return $tag->get_updated_html();
	}

	/** Set an attribute unless the content already has its own. */
	private function set( WP_HTML_Tag_Processor $tag, string $name, string $value ): void {
		if ( null === $tag->get_attribute( $name ) ) {
			$tag->set_attribute( $name, $value );
		}
	}
}
