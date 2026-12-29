<?php
/**
 * Title: Business homepage
 * Slug: shapely/page-business
 * Categories: shapely
 * Keywords: business, garden, services, nursery
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: A garden design practice with services, a garden tour, seasonal advice, questions and visiting hours. Use once with the Blocks template.
 *
 * @package Shapely
 */

?>
<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-gate","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-gate"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'Hawthorn Garden Co.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Gardens to live in', 'shapely' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We design, plant and look after gardens in Bristol and the surrounding villages.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#shapely-garden-services"><?php esc_html_e( 'Our services', 'shapely' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#shapely-visit"><?php esc_html_e( 'Plan a visit', 'shapely' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/moon-gate.webp' ) ); ?>" alt="<?php esc_attr_e( 'A path through grasses and Japanese maples leads to a circular wooden gate.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-garden-work","layout":{"type":"default"}} -->
<div id="shapely-garden-services" class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-garden-work"><!-- wp:group {"className":"shapely-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group shapely-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What we do', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'From a single border to a whole garden', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/stone-path.webp' ) ); ?>" alt="<?php esc_attr_e( 'Stone steps lead uphill through a moss garden.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Garden design', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Make room for a table, a washing line and a path to the shed. We draw a plan around the way you use the space.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/lavender.webp' ) ); ?>" alt="<?php esc_attr_e( 'A low lavender border follows the curve of a path.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Planting plans', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We choose plants for your soil and light, then lay them out in the garden so you can see the spacing before we dig.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/roses.webp' ) ); ?>" alt="<?php esc_attr_e( 'Coral garden roses catch the afternoon sun.', 'shapely' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Seasonal care', 'shapely' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We return to prune roses, divide perennials and show you what to cut back and what to leave for winter.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-project","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-project"><!-- wp:columns {"className":"shapely-story"} -->
<div class="wp-block-columns shapely-story"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/courtyard.webp' ) ); ?>" alt="<?php esc_attr_e( 'Yellow chairs and round tables in a leafy courtyard.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'A garden in detail', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Lunch under the trees', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The brief was simple. A sheltered spot for coffee in the morning and enough shade for lunch in July.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Moving the tables away from the wall made space for a deep border. Ferns now fill the gaps beneath the canopy.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Courtyard garden · Dappled shade', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-workshop","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-workshop"><!-- wp:columns {"className":"shapely-story"} -->
<div class="wp-block-columns shapely-story"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'At the potting bench', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A morning with terracotta', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bring a pot with a drainage hole. We’ll show you how to mix compost and plant a small herb garden to take home.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'First Saturday of the month · 10 am to noon', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/terracotta.webp' ) ); ?>" alt="<?php esc_attr_e( 'Terracotta flowerpots, saucers and jugs stacked on a bench.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-answers","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-answers"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Before we meet', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A photo of the garden in the morning and another late in the day help us understand the light.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can we keep the trees we have?', 'shapely' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. We mark the trees, shrubs and favourite plants on the survey before drawing a new layout.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do you work on small gardens?', 'shapely' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'We take on courtyards, balconies and single borders. Bring rough measurements so we can suggest a starting point.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'When should I get in touch?', 'shapely' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Come by in any season. Autumn is a good time to plan spring planting and reserve bare-root trees.', 'shapely' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shapely-page shapely-business shapely-photo shapely-visits","layout":{"type":"default"}} -->
<div id="shapely-visit" class="wp-block-group alignfull shapely-page shapely-business shapely-photo shapely-visits"><!-- wp:columns {"className":"shapely-story"} -->
<div class="wp-block-columns shapely-story"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"shapely-kicker"} -->
<p class="shapely-kicker"><?php esc_html_e( 'Visit Hawthorn', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The garden room', 'shapely' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shapely-lead"} -->
<p class="shapely-lead"><?php esc_html_e( 'Friday and Saturday, 10 am to 4 pm', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Come through the timber gate behind the nursery. We keep planting plans on the long table and the kettle is usually on.', 'shapely' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shapely-caption"} -->
<p class="shapely-caption"><?php esc_html_e( 'Clifton, Bristol · Drop in during opening hours', 'shapely' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/garden-room.webp' ) ); ?>" alt="<?php esc_attr_e( 'An open-sided garden room with chairs and small tables under a timber roof.', 'shapely' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
