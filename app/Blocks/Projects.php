<?php
/**
 * Projects section, heading included. Prints nothing until one is published.
 *
 * @package ericrees
 */

namespace EricRees\Blocks;

defined( 'ABSPATH' ) || exit;

use EricRees\Content\ProjectRepository;

final class Projects extends Block {

	public const NAME   = 'projects';
	public const ANCHOR = 'projects';

	public function __construct( private readonly ProjectRepository $projects ) {}

	protected function title(): string {
		return __( 'Projects', 'ericrees' );
	}

	protected function data(): ?array {
		$projects = $this->projects->all();
		return $projects ? compact( 'projects' ) : null;
	}
}
