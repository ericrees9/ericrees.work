<?php
/**
 * Work history.
 *
 * @package ericrees
 * @var array{jobs:array,marketing:\EricRees\Content\Role[]} $args
 */

use EricRees\Content\Role;
use EricRees\Content\RoleKind;
use EricRees\View;

defined( 'ABSPATH' ) || exit;
?>
<div class="work">
	<?php foreach ( $args['jobs'] as list( 'role' => $ericrees_role, 'clients' => $ericrees_clients ) ) : ?>
		<article id="<?php echo esc_attr( $ericrees_role->slug ); ?>">
			<header>
				<h3><?php echo esc_html( $ericrees_role->employer ); ?></h3>
				<p><?php echo esc_html( $ericrees_role->position ); ?></p>
				<p><span class="dates"><?php echo View::dates( $ericrees_role->dates() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in View::dates(). ?></span></p>
				<p><?php echo esc_html( $ericrees_role->place ); ?></p>
			</header>
			<div>
				<?php echo do_blocks( $ericrees_role->content ); // phpcs:ignore WordPress.Security.EscapeOutput -- Block content. ?>
				<?php if ( $ericrees_clients ) : ?>
					<ul class="clients">
						<?php foreach ( $ericrees_clients as $ericrees_client ) : ?>
							<li>
								<h4><?php echo esc_html( $ericrees_client->employer ); ?></h4>
								<span class="dates"><?php echo View::dates( $ericrees_client->dates() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in View::dates(). ?></span>
								<?php echo do_blocks( $ericrees_client->content ); // phpcs:ignore WordPress.Security.EscapeOutput -- Block content. ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>

	<?php if ( $args['marketing'] ) : ?>
		<article class="before">
			<header>
				<h3><?php echo esc_html( RoleKind::Words->heading() ); ?></h3>
				<p><span class="dates"><?php echo View::dates( Role::years_of( $args['marketing'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in View::dates(). ?></span></p>
			</header>
			<ul>
				<?php foreach ( $args['marketing'] as $ericrees_role ) : ?>
					<li id="<?php echo esc_attr( $ericrees_role->slug ); ?>">
						<b><?php echo esc_html( $ericrees_role->employer ); ?></b>
						<span><?php echo esc_html( $ericrees_role->position ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</article>
	<?php endif; ?>
</div>
