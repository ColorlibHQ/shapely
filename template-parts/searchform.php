<?php
/**
 * Shared site search markup for the WordPress template and legacy callers.
 *
 * @package Shapely
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shapely_field_id = wp_unique_id( 'shapely-search-field-' );
?>
<div class="search-form-wrapper">
	<label class="screen-reader-text" for="<?php echo esc_attr( $shapely_field_id ); ?>"><?php echo esc_html_x( 'Search for:', 'label', 'shapely' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $shapely_field_id ); ?>" class="search-field" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'shapely' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
	<button type="submit" class="search-submit">
		<span class="screen-reader-text"><?php echo esc_html_x( 'Search', 'submit button', 'shapely' ); ?></span>
		<i class="fa-solid fa-search" aria-hidden="true"></i>
	</button>
</div>
