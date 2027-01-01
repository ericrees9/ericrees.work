<?php
/**
 * Projects. CSS runs the first one as the lead story.
 *
 * @package ericrees
 * @var array{projects:\EricRees\Content\Project[]} $args
 */

use EricRees\Blocks\Projects;
use EricRees\Content\ProjectPostType;

defined( 'ABSPATH' ) || exit;
?>
<h2 id="<?php echo esc_attr( Projects::ANCHOR ); ?>"><?php esc_html_e( 'Projects', 'ericrees' ); ?></h2>
<div class="projects">
	<?php foreach ( $args['projects'] as $ericrees_project ) : ?>
		<article id="<?php echo esc_attr( $ericrees_project->slug ); ?>">
			<?php echo get_the_post_thumbnail( $ericrees_project->id, ProjectPostType::IMAGE_SIZE ); ?>
			<h3>
				<?php if ( $ericrees_project->link ) : ?>
					<a href="<?php echo esc_url( $ericrees_project->link ); ?>"><?php echo esc_html( $ericrees_project->title ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $ericrees_project->title ); ?>
				<?php endif; ?>
			</h3>
			<?php if ( $ericrees_project->byline() ) : ?>
				<p class="byline"><?php echo esc_html( $ericrees_project->byline() ); ?></p>
			<?php endif; ?>
			<?php echo do_blocks( $ericrees_project->content ); // phpcs:ignore WordPress.Security.EscapeOutput -- Block content. ?>
		</article>
	<?php endforeach; ?>
</div>
