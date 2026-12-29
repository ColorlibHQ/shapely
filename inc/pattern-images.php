<?php
/**
 * Responsive images for the bundled homepage patterns.
 *
 * @package Shapely
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supply image metadata that WordPress normally gets from the Media Library.
 *
 * @param string $content Rendered image block.
 * @param array  $block   Parsed block.
 * @return string
 */
function shapely_pattern_image_attributes( $content, $block ) {
	if ( ! empty( $block['attrs']['id'] ) || false === strpos( $content, '/assets/images/patterns/' ) ) {
		return $content;
	}

	// Run after core's lightbox filter and only modify the inline image.
	$image = new WP_HTML_Tag_Processor( $content );
	if ( ! $image->next_tag( 'img' ) ) {
		return $content;
	}

	$src = $image->get_attribute( 'src' );
	if ( ! is_string( $src ) ) {
		return $content;
	}

	// Full width, full height, smaller width and desktop slot in viewport units.
	// The three service photos share 84.4vw after side padding and column gaps.
	static $photos = array(
		'alpenglow'       => array( 2048, 1365, 960, 100 ),
		'black-sand'      => array( 1200, 900, 600, 50 ),
		'ice'             => array( 960, 720, 480, 33 ),
		'hikers'          => array( 1080, 717, 540, 33 ),
		'turf-house'      => array( 900, 675, 480, 33 ),
		'lagoon'          => array( 1080, 720, 540, 33 ),
		'annapurna'       => array( 1920, 873, 960, 100 ),
		'photographer'    => array( 880, 587, 440, 50 ),
		'moon-gate'       => array( 1280, 853, 720, 56 ),
		'stone-path'      => array( 684, 912, 420, 29 ),
		'lavender'        => array( 684, 911, 420, 29 ),
		'roses'           => array( 776, 1035, 420, 29 ),
		'courtyard'       => array( 1000, 563, 500, 50 ),
		'garden-room'     => array( 784, 1176, 450, 50 ),
		'terracotta'      => array( 784, 588, 450, 50 ),
		'lounge'          => array( 1760, 1325, 960, 100 ),
		'villa'           => array( 1190, 794, 600, 50 ),
		'courtyard-house' => array( 840, 1120, 420, 33 ),
		'dining-room'     => array( 1160, 773, 580, 50 ),
		'spiral'          => array( 840, 1260, 420, 33 ),
		'stools'          => array( 900, 600, 450, 50 ),
		'sketchbook'      => array( 640, 855, 360, 50 ),
	);

	$slug = basename( $src, '.webp' );
	$base = get_template_directory_uri() . '/assets/images/patterns/';
	if ( ! isset( $photos[ $slug ] ) || $base . $slug . '.webp' !== $src ) {
		return $content;
	}

	list( $width, $height, $small, $slot ) = $photos[ $slug ];

	// Leave custom sizing alone. Core chooses loading priority in wp_filter_content_tags().
	if ( null === $image->get_attribute( 'width' ) && null === $image->get_attribute( 'height' ) ) {
		$image->set_attribute( 'width', (string) $width );
		$image->set_attribute( 'height', (string) $height );
	}

	if ( null === $image->get_attribute( 'srcset' ) ) {
		$image->set_attribute( 'srcset', "{$base}{$slug}-{$small}.webp {$small}w, {$src} {$width}w" );
		if ( null === $image->get_attribute( 'sizes' ) ) {
			$image->set_attribute( 'sizes', 100 === $slot ? '100vw' : "(min-width: 782px) {$slot}vw, 100vw" );
		}
	}

	$html = $image->get_updated_html();
	if ( false !== strpos( $html, 'wp-lightbox-container' ) ) {
		return shapely_pattern_lightbox_dimensions( $html, $src, $width, $height );
	}
	return $html;
}
add_filter( 'render_block_core/image', 'shapely_pattern_image_attributes', 20, 2 );

/**
 * Core has no attachment metadata for theme files. Without the full dimensions,
 * the lightbox can inherit the small, density-adjusted width of a thumbnail.
 *
 * @param string $html   Image block HTML.
 * @param string $src    Verified theme URL.
 * @param int    $width  Original image width.
 * @param int    $height Original image height.
 * @return string
 */
function shapely_pattern_lightbox_dimensions( $html, $src, $width, $height ) {
	$figure = new WP_HTML_Tag_Processor( $html );
	if ( ! $figure->next_tag( 'figure' ) || ! $figure->has_class( 'wp-lightbox-container' ) ) {
		return $html;
	}

	$context = json_decode( (string) $figure->get_attribute( 'data-wp-context' ), true );
	if ( ! is_array( $context ) ) {
		return $html;
	}

	$dimensions = array(
		'targetWidth'  => $width,
		'targetHeight' => $height,
	);

	// Current core uses the image store. Older versions carry the data on the figure.
	$id     = $context['imageId'] ?? null;
	$stored = is_string( $id ) && function_exists( 'wp_interactivity_state' );
	$legacy = isset( $context['core']['image']['imageUploadedSrc'] );

	if ( $stored ) {
		$meta = wp_interactivity_state( 'core/image' )['metadata'][ $id ] ?? array();
	} elseif ( $legacy ) {
		$meta = $context['core']['image'];
	} else {
		$meta = $context;
	}

	$url = $meta['uploadedSrc'] ?? $meta['imageUploadedSrc'] ?? null;
	if ( $url !== $src || 'none' !== ( $meta['targetWidth'] ?? null ) || 'none' !== ( $meta['targetHeight'] ?? null ) ) {
		return $html;
	}

	if ( $stored ) {
		wp_interactivity_state( 'core/image', array( 'metadata' => array( $id => $dimensions ) ) );
		return $html;
	}

	// Older core sizes the overlay from the cropped thumbnail. Fit the full photo
	// when there is no explicit scale setting, keeping the inline crop unchanged.
	if ( isset( $meta['scaleAttr'] ) && in_array( $meta['scaleAttr'], array( '', false ), true ) ) {
		$dimensions['scaleAttr'] = 'contain';
	}

	if ( $legacy ) {
		$context['core']['image'] = array_merge( $meta, $dimensions );
	} else {
		$context = array_merge( $context, $dimensions );
	}
	$figure->set_attribute( 'data-wp-context', wp_json_encode( $context, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP ) );
	return $figure->get_updated_html();
}
