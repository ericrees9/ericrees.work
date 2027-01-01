<?php
/**
 * What sort of role it is, which decides how it is drawn and listed.
 *
 * @package ericrees
 */

namespace EricRees\Content;

defined( 'ABSPATH' ) || exit;

enum RoleKind: string {

	case Code   = 'code';
	case Words  = 'words';
	case School = 'school';

	public function label(): string {
		return match ( $this ) {
			self::Code   => __( 'Development (full entry)', 'ericrees' ),
			self::Words  => __( 'Marketing (short entry)', 'ericrees' ),
			self::School => __( 'Course (summary only)', 'ericrees' ),
		};
	}

	/** Heading for this kind in the career summary and work history. */
	public function heading(): string {
		return match ( $this ) {
			self::Code   => __( 'Web development', 'ericrees' ),
			self::Words  => __( 'Marketing and content', 'ericrees' ),
			self::School => __( 'Retraining', 'ericrees' ),
		};
	}

	/** @return array<string,string> Value => label. */
	public static function options(): array {
		$options = array();
		foreach ( self::cases() as $kind ) {
			$options[ $kind->value ] = $kind->label();
		}
		return $options;
	}
}
