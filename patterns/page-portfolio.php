<?php
/**
 * Title: Portfolio homepage
 * Slug: shapely/page-portfolio
 * Categories: shapely
 * Keywords: portfolio, photography, landscape, gallery
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: A photographer’s portfolio with an expanding gallery, a panoramic print, a profile and recent posts. Use once with the Blocks template.
 *
 * @package Shapely
 */

$shapely_search_attributes = array(
	'label'      => __( 'Search the portfolio', 'shapely' ),
	'showLabel'  => false,
	'buttonText' => __( 'Search', 'shapely' ),
);
?>
<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-exposure","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-exposure"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/alpenglow.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sunrise catches the snow on a mountain face above a dark ridge.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-overlay","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-overlay"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'Landscape photography', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'First light', 'shapely' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A collection of photographs from the high Himalayas to the black beaches of Iceland.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#shapely-work"><?php esc_html_e( 'View the work', 'shapely' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#shapely-artist"><?php esc_html_e( 'About me', 'shapely' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-plates","layout":{"type":"default"}} -->
<div id="shapely-work" class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-plates"><!-- wp:group {"className":"shapely-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Selected work', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Iceland series', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"shapely-pair"} -->
<div class="wp-block-columns shapely-pair"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/black-sand.webp' ) ); ?>" alt="<?php esc_attr_e( 'Surf traces a black beach towards volcanic sea stacks.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The black beach', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'South coast', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/ice.webp' ) ); ?>" alt="<?php esc_attr_e( 'A shard of clear ice lies on wet black pebbles.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The thaw', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Diamond Beach', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"shapely-trio"} -->
<div class="wp-block-columns shapely-trio"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/hikers.webp' ) ); ?>" alt="<?php esc_attr_e( 'Two hikers cross a steaming Icelandic hillside.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'In the steam', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Walking trail', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/turf-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'A red roof and a turf house sit beneath a bare hillside.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Shelter', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Kirkjubæjarklaustur', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/lagoon.webp' ) ); ?>" alt="<?php esc_attr_e( 'Blue ice floats in a lagoon at the foot of snowy peaks.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Drift', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Glacial lagoon', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-panorama","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-panorama"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/annapurna.webp' ) ); ?>" alt="<?php esc_attr_e( 'The pink peaks of Annapurna and a row of dark houses reflect in a still lake.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Annapurna, Nepal', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Panoramic print, 90 × 40 cm', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-portrait","layout":{"type":"default"}} -->
<div id="shapely-artist" class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-portrait"><!-- wp:columns {"className":"shapely-story"} -->
<div class="wp-block-columns shapely-story"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'About the photographer', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'An hour before the sun', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'I pack in the dark. A flask, two lenses and a strip of tape on the tripod leg to mark the height I used yesterday.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most of my pictures start with a walk and a pencilled mark on a map. I go back to the same spot until I know where the light will fall.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/photographer.webp' ) ); ?>" alt="<?php esc_attr_e( 'A photographer looks across Loch Torridon towards the Scottish Highlands.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-editions","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-editions"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'The print room', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Prints & editions', 'shapely' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Paper and sizes', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Small prints are 30 × 40 cm. Larger pieces come with a white border and a note on where the photograph was made.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Viewing a print', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Visit the studio on the first Saturday of each month to compare papers and see the collection at full size.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-journal","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-journal"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Field notes', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Field notes will appear here. For now, explore the photographs above.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-portfolio shapely-photo shapely-lookup","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-portfolio shapely-photo shapely-lookup"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Search the journal', 'shapely' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:search <?php echo serialize_block_attributes( $shapely_search_attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes JSON for block comment context. ?> /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
