<?php
/**
 * Site search. WordPress applies the standard form filters after this template.
 *
 * @package Shapely
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>"
	<?php if ( ! empty( $args['aria_label'] ) ) : ?>
		aria-label="<?php echo esc_attr( $args['aria_label'] ); ?>"
	<?php endif; ?>
>
	<?php get_template_part( 'template-parts/searchform' ); ?>
</form>
