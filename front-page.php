<?php
/**
 * The one page.
 *
 * @package ericrees
 */

use EricRees\Front\Assets;
use EricRees\Theme;

if ( ! is_page() ) {
	// No static front page yet, so there is nothing to lay out.
	require __DIR__ . '/index.php';
	return;
}

get_header();
the_post();
?>
<header class="masthead">
	<p class="folio">
		<span><?php bloginfo( 'description' ); ?></span>
		<time datetime="<?php echo esc_attr( get_the_modified_date( 'Y-m-d' ) ); ?>"><?php /* translators: %s: date. */ printf( esc_html__( 'Updated %s', 'ericrees' ), esc_html( get_the_modified_date( 'F j, Y' ) ) ); ?></time>
	</p>
	<h1><?php the_title(); ?></h1>
	<!--
		Psst. Drag this green band up or down, or focus the two lines below the name
		and use the arrow keys. Double-click to reset. The name is set in a variable
		font with a custom height axis (HGHT), so the letters grow but their strokes don't.
	-->
	<div class="grip" role="slider" tabindex="0" aria-orientation="vertical" aria-label="<?php esc_attr_e( 'Height of the name', 'ericrees' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" hidden></div>
</header>
<?php
Assets::print_script();
?>
<nav class="sections" aria-label="<?php esc_attr_e( 'Sections', 'ericrees' ); ?>">
	<div>
		<?php foreach ( Theme::instance()->navigation->sections( get_the_content() ) as $ericrees_id => $ericrees_label ) : ?>
			<a href="#<?php echo esc_attr( $ericrees_id ); ?>"><?php echo esc_html( $ericrees_label ); ?></a>
		<?php endforeach; ?>
	</div>
</nav>
<main id="main"><?php the_content(); ?></main>
<?php
get_footer();
