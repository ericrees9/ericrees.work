<?php
/**
 * Close the doors a one-page site does not use. This is a smaller target, not a
 * firewall: updates, strong passwords and 2FA still do most of the work.
 *
 * @package ericrees
 */

namespace EricRees;

defined( 'ABSPATH' ) || exit;

use EricRees\Contracts\Service;

final class Lockdown implements Service {

	public function register(): void {
		$this->refuse_xmlrpc();
		add_filter( 'wp_headers', array( $this, 'remove_pingback_header' ) );
		add_filter( 'comments_open', '__return_false' );
		add_filter( 'pings_open', '__return_false' );
		add_filter( 'rest_endpoints', array( $this, 'hide_user_endpoints' ) );
		add_filter( 'wp_sitemaps_add_provider', array( $this, 'remove_user_sitemap' ), 10, 2 );
		add_action( 'template_redirect', array( $this, 'redirect_author_archives' ), 1 );
	}

	private function refuse_xmlrpc(): void {
		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			status_header( 403 );
			exit;
		}
	}

	/**
	 * @param array<string,string> $headers Response headers.
	 * @return array<string,string>
	 */
	public function remove_pingback_header( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return $headers;
	}

	/**
	 * Hide the REST user list from logged-out visitors.
	 *
	 * @param array<string,mixed> $endpoints REST routes.
	 * @return array<string,mixed>
	 */
	public function hide_user_endpoints( array $endpoints ): array {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		return array_filter( $endpoints, fn( $route ) => ! str_starts_with( $route, '/wp/v2/users' ), ARRAY_FILTER_USE_KEY );
	}

	/**
	 * @param mixed  $provider Sitemap provider.
	 * @param string $name     Provider name.
	 */
	public function remove_user_sitemap( mixed $provider, string $name ): mixed {
		return 'users' === $name ? false : $provider;
	}

	public function redirect_author_archives(): void {
		if ( is_author() || ( isset( $_GET['author'] ) && ! is_user_logged_in() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
}
