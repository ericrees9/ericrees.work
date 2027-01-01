<?php
/**
 * Description, Open Graph tags and Person schema for the front page.
 *
 * @package ericrees
 */

namespace EricRees\Front;

defined( 'ABSPATH' ) || exit;

use EricRees\Content\RoleRepository;
use EricRees\Contracts\Service;
use WP_HTML_Tag_Processor;
use WP_Post;

final class Metadata implements Service {

	public function __construct( private readonly RoleRepository $roles ) {}

	public function register(): void {
		add_action( 'wp_head', array( $this, 'print_tags' ), 5 );
	}

	public function print_tags(): void {
		$page = get_queried_object();
		if ( ! is_front_page() || ! $page instanceof WP_Post ) {
			return;
		}
		$tags = array(
			'og:title'       => wp_get_document_title(),
			'og:description' => $page->post_excerpt,
			'og:type'        => 'profile',
			'og:url'         => home_url( '/' ),
		);
		if ( $page->post_excerpt ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $page->post_excerpt ) );
		}
		foreach ( array_filter( $tags ) as $property => $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
		wp_print_inline_script_tag(
			(string) wp_json_encode( $this->person( $page ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ),
			array( 'type' => 'application/ld+json' )
		);
	}

	/**
	 * The page title, the current role, and every https link marked rel="me".
	 *
	 * @return array<string,mixed>
	 */
	private function person( WP_Post $page ): array {
		$person = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Person',
			'name'     => $page->post_title,
			'url'      => home_url( '/' ),
			'sameAs'   => $this->profiles( $page->post_content ),
		);
		$role = $this->roles->current();
		if ( $role ) {
			$person['jobTitle'] = $role->position;
			$person['worksFor'] = array(
				'@type' => 'Organization',
				'name'  => $role->employer,
			);
		}
		return $person;
	}

	/** @return list<string> */
	private function profiles( string $html ): array {
		$links = array();
		$tag   = new WP_HTML_Tag_Processor( $html );
		while ( $tag->next_tag( 'a' ) ) {
			$href = (string) $tag->get_attribute( 'href' );
			if ( str_starts_with( $href, 'https://' ) && in_array( 'me', explode( ' ', (string) $tag->get_attribute( 'rel' ) ), true ) ) {
				$links[] = $href;
			}
		}
		return $links;
	}
}
