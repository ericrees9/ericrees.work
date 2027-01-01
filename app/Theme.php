<?php
/**
 * Builds the theme's objects and registers them with WordPress.
 *
 * @package ericrees
 */

namespace EricRees;

defined( 'ABSPATH' ) || exit;

use EricRees\Blocks;
use EricRees\Content;
use EricRees\Contracts\Service;
use EricRees\Front;

final class Theme {

	private static ?self $instance = null;

	public readonly Content\RoleRepository $roles;
	public readonly Content\ProjectRepository $projects;
	public readonly Front\Navigation $navigation;

	private function __construct() {
		$this->roles      = new Content\RoleRepository();
		$this->projects   = new Content\ProjectRepository();
		$this->navigation = new Front\Navigation( $this->projects );
	}

	public static function instance(): self {
		return self::$instance ??= new self();
	}

	public function boot(): void {
		foreach ( $this->services() as $service ) {
			$service->register();
		}
	}

	/**
	 * To add a feature, write a class that implements Service and list it here.
	 *
	 * @return Service[]
	 */
	private function services(): array {
		return array(
			new Setup(),
			new Lockdown(),
			new Content\RolePostType(),
			new Content\ProjectPostType(),
			new Blocks\Career( $this->roles ),
			new Blocks\Work( $this->roles ),
			new Blocks\Projects( $this->projects ),
			new Front\Cleanup(),
			new Front\Assets(),
			new Front\Metadata( $this->roles ),
			new Front\Semantics(),
			new Front\EmailObfuscator(),
		);
	}
}
