<?php
/**
 * Career summary.
 *
 * @package ericrees
 * @var array{stages:array} $args
 */

use EricRees\Content\RoleKind;

defined( 'ABSPATH' ) || exit;
?>
<div class="career">
	<?php foreach ( $args['stages'] as $ericrees_stage ) : ?>
		<section class="stage <?php echo esc_attr( $ericrees_stage['kind']->value ); ?>">
			<header>
				<h2><?php echo esc_html( $ericrees_stage['kind']->heading() ); ?></h2>
				<time><?php echo esc_html( $ericrees_stage['years'] ); ?></time>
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
