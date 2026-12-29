<?php
/**
 * Title: Studio homepage
 * Slug: shapely/page-studio
 * Categories: shapely
 * Keywords: studio, interiors, architecture, design
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: An interiors practice with a project index, services, a design detail and a studio journal. Use once with the Blocks template.
 *
 * @package Shapely
 */

$shapely_search_attributes = array(
	'label'      => __( 'Search this site', 'shapely' ),
	'showLabel'  => false,
	'buttonText' => __( 'Search', 'shapely' ),
);
?>
<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-mast","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-mast"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Studio Alder', 'shapely' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p><?php esc_html_e( 'An interior architecture practice working on homes, restaurants and public spaces.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#shapely-services"><?php esc_html_e( 'Explore our services', 'shapely' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#shapely-journal"><?php esc_html_e( 'Read the journal', 'shapely' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-lead-image","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-lead-image"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/lounge.webp' ) ); ?>" alt="<?php esc_attr_e( 'A curved oak staircase rises above vivid lounge chairs and a sculpted wall.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shapely-plate","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-plate"><!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( '01   Shared spaces', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Oak, plaster and wool', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-commission","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-commission"><!-- wp:group {"className":"shapely-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Recent projects', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Architecture & interiors', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"shapely-pair"} -->
<div class="wp-block-columns shapely-pair"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/villa.webp' ) ); ?>" alt="<?php esc_attr_e( 'A white house with deep window openings against a dark blue sky.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'House on a slope', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Residential · Exterior', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/courtyard-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'A sheltered courtyard with pale plaster columns and hanging lamps.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The inner court', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Restoration · Guesthouse', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"shapely-reverse"} -->
<div class="wp-block-columns shapely-reverse"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/spiral.webp' ) ); ?>" alt="<?php esc_attr_e( 'A curved staircase seen from above in strong afternoon light.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Stair study', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Joinery · Public space', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/dining-room.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sunlight falls on round tables in a wood-panelled dining room.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Corner dining room', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Hospitality · Interior', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-practice","layout":{"type":"default"}} -->
<div id="shapely-services" class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-practice"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What we do', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We take on a handful of commissions each year, from the fit-out of a single room to the renovation of an entire house.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"shapely-line","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Interior architecture', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Room layouts, planning drawings and lighting studies.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shapely-line","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Furniture & joinery', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'One-off pieces, built-in storage and full-size prototypes.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shapely-line","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'On site', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Working drawings, visits with the trades and final installation.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-material","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-material"><!-- wp:columns {"className":"shapely-story"} -->
<div class="wp-block-columns shapely-story"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/stools.webp' ) ); ?>" alt="<?php esc_attr_e( 'Two stools sit at a long window counter in raking light.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'A detail from the studio', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The window seat', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A ledge just deep enough for a coffee cup became the busiest part of this room. We tested the height with a plywood offcut and two borrowed stools.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-process","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-process"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How we work', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bring a floor plan, a few photographs and a list of the things you would keep. Our first meeting takes place in the room itself.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/sketchbook.webp' ) ); ?>" alt="<?php esc_attr_e( 'A hand makes a note on paper beside a sunny window.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Open desk', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Each week we set aside an hour to look at early plans. Bring your drawings and a rough idea of the budget.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Thursdays · 3 to 4 pm', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-journal","layout":{"type":"default"}} -->
<div id="shapely-journal" class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-journal"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Studio journal', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our first studio note is on the way.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-studio shapely-photo shapely-lookup","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-studio shapely-photo shapely-lookup"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Search the archive', 'shapely' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:search <?php echo serialize_block_attributes( $shapely_search_attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes JSON for block comment context. ?> /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
