<?php
/**
 * Career summary.
 *
 * @package ericrees
 * @var array{stages:array} $args
 */

use EricRees\Content\RoleKind;
use EricRees\View;

defined( 'ABSPATH' ) || exit;
?>
<div class="career">
	<h2 class="visually-hidden"><?php esc_html_e( 'Career summary', 'ericrees' ); ?></h2>
	<?php foreach ( $args['stages'] as $ericrees_stage ) : ?>
		<section class="stage <?php echo esc_attr( $ericrees_stage['kind']->value ); ?>">
			<header>
				<h3><?php echo esc_html( $ericrees_stage['kind']->heading() ); ?></h3>
				<span class="dates"><?php echo View::dates( $ericrees_stage['years'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in View::dates(). ?></span>
			</header>
			<ul>
				<?php foreach ( $ericrees_stage['roles'] as $ericrees_role ) : ?>
					<li>
						<?php if ( RoleKind::School === $ericrees_role->kind ) : ?>
							<div class="name"><b><?php echo esc_html( $ericrees_role->employer ); ?></b> <span><?php echo esc_html( $ericrees_role->position ); ?></span></div>
						<?php else : ?>
							<a href="#<?php echo esc_attr( $ericrees_role->slug ); ?>"><b><?php echo esc_html( $ericrees_role->employer ); ?></b> <span><?php echo esc_html( $ericrees_role->position ); ?></span></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>
</div>
