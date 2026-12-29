<?php
/**
 * Template Name: Blocks (full width, no title)
 * Template Post Type: page
 *
 * A canvas for pages built from blocks and the theme's patterns: the header
 * and footer, and the page content at full width with no title band. Wide and
 * full-width blocks break out to the container and the screen edge; everything
 * else is held to the content width.
 *
 * @package Shapely
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'shapely-blocks' ); ?>>
		<?php
		// Check the final markup once so dynamic blocks and password forms work too.
		ob_start();
		the_content();
		$shapely_content = ob_get_clean();
		$shapely_tags    = new WP_HTML_Tag_Processor( $shapely_content );
		if ( ! $shapely_tags->next_tag( 'H1' ) ) :
			?>
			<h1 class="screen-reader-text"><?php the_title(); ?></h1>
		<?php endif; ?>
		<div class="entry-content">
			<?php
			echo $shapely_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already processed by the_content().
			unset( $shapely_content, $shapely_tags );
			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'shapely' ),
					'after'  => '</div>',
				)
			);
			?>
		</div><!-- .entry-content -->
	</article>
	<?php
endwhile;

get_footer();
