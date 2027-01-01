<?php
/**
 * Fallback for posts, other pages and 404s.
 *
 * @package ericrees
 */

get_header();
?>
<header class="top"><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p></header>
<main id="main">
<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article class="entry">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
<?php else : ?>
	<h1><?php esc_html_e( 'Page not found', 'ericrees' ); ?></h1>
	<p><?php esc_html_e( 'This site is a single page now.', 'ericrees' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to it', 'ericrees' ); ?></a></p>
<?php endif; ?>
</main>
<?php
get_footer();
