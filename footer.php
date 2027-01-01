<?php
/**
 * Page footer.
 *
 * @package ericrees
 */

use EricRees\Front\Assets;

defined( 'ABSPATH' ) || exit;

// Scripts print first, so the line below can check whether a plugin added any.
wp_footer();
?>
<footer class="colophon">
	<p class="end">
		<span aria-hidden="true" title="<?php esc_attr_e( 'Newsroom shorthand for the end of a story', 'ericrees' ); ?>">&ndash; 30 &ndash;</span>
		<span class="visually-hidden"><?php esc_html_e( '30, newsroom shorthand for the end of a story', 'ericrees' ); ?></span>
	</p>
	<p>
		<?php
		printf(
			/* translators: 1: milliseconds, 2: number of queries. */
			esc_html__( 'WordPress built this page in %1$s ms with %2$s database queries.', 'ericrees' ),
			esc_html( number_format_i18n( timer_float() * 1000 ) ),
			esc_html( number_format_i18n( get_num_queries() ) )
		);
		if ( is_front_page() && is_page() && ! wp_scripts()->done ) {
			echo ' ';
			/* translators: %s: size in kilobytes. */
			printf( esc_html__( 'JavaScript: %s KB.', 'ericrees' ), esc_html( number_format_i18n( Assets::script_size(), 1 ) ) );
		}
		?>
	</p>
</footer>
</body>
</html>
