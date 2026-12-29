<?php
/**
 * Shapely functions and definitions.
 *
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Shapely
 *
 * Theme metadata (version, Requires at least, Tested up to, Requires PHP) lives
 * in style.css, which is the only file WordPress reads it from. It was also
 * duplicated here, and the two copies had already drifted apart -- do not
 * reintroduce it.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Ensure WordPress is loaded
if ( ! function_exists( 'add_action' ) ) {
	die( 'WordPress is not loaded properly.' );
}

if ( ! defined( 'SHAPELY_VERSION' ) ) {
	$shapely_theme = wp_get_theme( get_template() );
	/**
	 * Theme version, used to bust asset caches on update.
	 *
	 * Every enqueue previously omitted a version, so WordPress fell back to its
	 * own release number and browsers kept serving stale CSS/JS after a theme
	 * update.
	 */
	define( 'SHAPELY_VERSION', $shapely_theme->get( 'Version' ) ? $shapely_theme->get( 'Version' ) : '1.0.0' );
	unset( $shapely_theme );
}

/*
 * Load required files. Each of these was previously required twice (here and
 * again at the bottom of this file); require_once made the second pass a no-op,
 * so the duplicate block has been removed.
 *
 * Custom customizer controls are loaded from within inc/customizer.php.
 */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/extras.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/jetpack.php';
require_once get_template_directory() . '/inc/class-shapely-bootstrap-navwalker.php';
require_once get_template_directory() . '/inc/socialnav.php';
require_once get_template_directory() . '/inc/class-shapely-related-posts.php';
require_once get_template_directory() . '/inc/class-shapely.php';
require_once get_template_directory() . '/inc/class-shapely-builder.php';
require_once get_template_directory() . '/inc/block-editor.php';
require_once get_template_directory() . '/inc/pattern-images.php';
require_once get_template_directory() . '/inc/class-shapely-migrations.php';

if ( ! defined( 'SHAPELY_SETUP_LOADED' ) ) {
	define( 'SHAPELY_SETUP_LOADED', true );
}

// Initialize theme setup
if ( ! function_exists( 'shapely_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function shapely_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'shapely', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/**
		 * Add support for the custom logo functionality
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 55,
				'width'       => 135,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		add_theme_support(
			'custom-header',
			apply_filters(
				'shapely_custom_header_args',
				array(
					'default-image'      => '',
					'default-text-color' => '000000',
					'width'              => 1900,
					'height'             => 225,
					'flex-width'         => true,
				)
			)
		);

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'primary'     => esc_html__( 'Primary', 'shapely' ),
				'social-menu' => esc_html__( 'Social Menu', 'shapely' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				// Drop the legacy type="text/css" / type="text/javascript" attributes.
				'style',
				'script',
				'navigation-widgets',
			)
		);

		/*
		 * Block editor support. Without responsive-embeds, embedded iframes
		 * overflow their column on narrow viewports.
		 */
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		/*
		 * Core's default block styles. Without this, blocks that rely on them
		 * -- separators, the gallery, quote variations -- fall back to
		 * unstyled markup on the front end.
		 */
		add_theme_support( 'wp-block-styles' );

		/*
		 * Make the editor canvas resemble the front end. Enqueued rather than
		 * inlined so it is cached and overridable by a child theme.
		 */
		// Without editor-styles support the block editor ignores add_editor_style().
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/google-fonts.css', 'assets/css/editor-style.css', 'assets/css/homepages.css' ) );

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'shapely_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		add_image_size( 'shapely-full', 1110, 530, true );
		add_image_size( 'shapely-featured', 730, 350, true );
		add_image_size( 'shapely-grid', 350, 300, true );

		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		add_theme_support( 'customize-selective-refresh-widgets' );

		// Enable Shortcodes in widgets
		add_filter( 'widget_text', 'do_shortcode' );
	}
endif;
add_action( 'after_setup_theme', 'shapely_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function shapely_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'shapely_content_width', 1140 );
}

add_action( 'after_setup_theme', 'shapely_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function shapely_widgets_init() {
	register_sidebar(
		array(
			'id'            => 'sidebar-1',
			'name'          => esc_html__( 'Sidebar', 'shapely' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'id'            => 'sidebar-home',
			'name'          => esc_html__( 'Homepage', 'shapely' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i < 5; $i++ ) {
		register_sidebar(
			array(
				'id'            => 'footer-widget-' . $i,
				/* translators: %s: footer column number */
				'name'          => sprintf( esc_html__( 'Footer Widget %s', 'shapely' ), $i ),
				'description'   => esc_html__( 'Used for footer widget area', 'shapely' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}

	if ( shapely_is_woocommerce_activated() ) {
		register_sidebar(
			array(
				'id'            => 'shop-sidebar',
				'name'          => esc_html__( 'Shop Sidebar', 'shapely' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}

add_action( 'widgets_init', 'shapely_widgets_init' );

if ( ! function_exists( 'shapely_needs_full_fontawesome' ) ) :
	/**
	 * Whether the page needs icons outside the theme's own subset.
	 *
	 * shapely-companion's Features and Video widgets print a Font Awesome class
	 * the site owner picked from the full 4.x list, and the plugin looks for its
	 * icon stylesheet at a path the theme stopped shipping in 1.3.3. With only
	 * the subset those icons rendered as empty squares.
	 *
	 * @return bool
	 */
	function shapely_needs_full_fontawesome() {
		return is_active_widget( false, false, 'shapely_home_features' ) || is_active_widget( false, false, 'shapely_video_widget' );
	}
endif;

if ( ! function_exists( 'shapely_needs_flexslider' ) ) :
	/**
	 * Keep legacy sliders unless this is a block starter without slider content.
	 * Code adding a slider dynamically can use the shapely_load_flexslider filter.
	 *
	 * @return bool
	 */
	function shapely_needs_flexslider() {
		if ( ! is_page_template( 'page-templates/template-blocks.php' ) || is_child_theme() || is_customize_preview() ) {
			return true;
		}

		$content = get_post_field( 'post_content', get_queried_object_id(), 'raw' );
		if ( ! str_contains( $content, 'shapely-page ' ) && ! str_contains( $content, 'id="shapely-services"' ) ) {
			return true;
		}

		// Preserve custom HTML, shortcodes, synced patterns and slider widgets.
		if ( preg_match( '/flexslider|slider-(all|paging|arrow|thumb)-controls|logo-carousel|\[[a-z_]|<!-- wp:(?:block|pattern|html|shortcode)\b/i', $content ) ) {
			return true;
		}

		return is_active_widget( false, false, 'shapely_home_clients' ) || is_active_widget( false, false, 'shapely_home_testimonial' );
	}
endif;

/**
 * Enqueue scripts and styles.
 */
function shapely_scripts() {
	$uri = get_template_directory_uri();

	// Add Bootstrap default CSS
	wp_enqueue_style( 'shapely-bootstrap', $uri . '/assets/css/bootstrap.min.css', array(), '3.4.1-1' );

	/*
	 * Font Awesome 7, registered under a theme-specific handle rather than the
	 * generic 'font-awesome'. WordPress deduplicates by handle, so a plugin that
	 * registers 'font-awesome' first (Elementor ships 4.7 under that name) would
	 * otherwise stop the theme's copy loading, and the fa-brands / fa-solid
	 * classes the theme renders do not exist in 4.x.
	 *
	 * By default only a subset is loaded: the glyphs this theme renders, built
	 * by .github/build-icon-subset.py. A site that uses Font Awesome classes in
	 * its own content -- a widget, a page builder, a child theme -- can load the
	 * complete set, which also maps Font Awesome 4 names such as
	 * "fa fa-paper-plane-o" onto version 7:
	 *
	 *     add_filter( 'shapely_full_fontawesome', '__return_true' );
	 *
	 * Versioned with SHAPELY_VERSION, not the Font Awesome version: the file is
	 * served cache-control: immutable, and the upstream version does not change
	 * when the bundled copy is rebuilt.
	 */
	$fa_uri = $uri . '/assets/css/fontawesome/';
	if ( apply_filters( 'shapely_full_fontawesome', shapely_needs_full_fontawesome() ) ) {
		wp_enqueue_style( 'shapely-font-awesome', $fa_uri . 'all.min.css', array(), SHAPELY_VERSION );
	} else {
		wp_enqueue_style( 'shapely-font-awesome', $fa_uri . 'subset/fontawesome-subset.min.css', array(), SHAPELY_VERSION );
	}

	// Add Google Fonts
	wp_enqueue_style( 'shapely-fonts', $uri . '/assets/css/google-fonts.css', array(), SHAPELY_VERSION );

	// Keep handles available to plugins even when the starter has no slider.
	$load_slider = apply_filters( 'shapely_load_flexslider', shapely_needs_flexslider() );
	wp_register_style( 'shapely-flexslider', $uri . '/assets/css/flexslider.css', array(), SHAPELY_VERSION );
	if ( $load_slider ) {
		wp_enqueue_style( 'shapely-flexslider' );
	}

	//Add custom theme css
	wp_enqueue_style( 'shapely-style', get_stylesheet_uri(), array(), SHAPELY_VERSION );

	//Add custom placeholder image css
	wp_enqueue_style( 'shapely-custom', $uri . '/assets/css/custom.css', array(), SHAPELY_VERSION );

	// Load the shared pattern styles only on pages that can use them.
	if ( is_singular() ) {
		$content = get_post_field( 'post_content', get_queried_object_id(), 'raw' );
		if ( str_contains( $content, 'shapely-page ' ) || str_contains( $content, 'shapely/page-' ) || str_contains( $content, '<!-- wp:block ' ) ) {
			wp_enqueue_style( 'shapely-homepages', get_theme_file_uri( 'assets/css/homepages.css' ), array( 'shapely-style' ), SHAPELY_VERSION );
		}
	}

	// rtl.css is emitted automatically by core's locale_stylesheet() on wp_head.

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( post_type_exists( 'jetpack-portfolio' ) ) {
		wp_enqueue_script( 'jquery-masonry' );
	}

	/*
	 * Restores the jQuery utilities that jQuery 4 removed and the bundled
	 * FlexSlider and OwlCarousel still call ($.camelCase, $.type, ...), plus
	 * the deprecated event aliases. No-op on jQuery 3.x.
	 */
	wp_register_script( 'shapely-jquery-compat', $uri . '/assets/js/jquery-compat.js', array( 'jquery' ), SHAPELY_VERSION, true );

	wp_register_script( 'shapely-flexslider', $uri . '/assets/js/flexslider.min.js', array( 'jquery', 'shapely-jquery-compat' ), '2.7.2', true );
	if ( $load_slider ) {
		wp_enqueue_script( 'shapely-jquery-compat' );
		wp_enqueue_script( 'shapely-flexslider' );
	}

	if ( is_page_template( 'page-templates/template-home.php' ) || is_page_template( 'page-templates/template-widget.php' ) ) {
		wp_enqueue_script( 'shapely-parallax', $uri . '/assets/js/parallax.min.js', array( 'jquery' ), '1.5.0-shapely.1', true );
	}
	/*
	 * OwlCarousel drives only the related posts carousel, which is printed on
	 * single posts and projects. It was loaded on every page.
	 */
	$related_posts = get_theme_mod( 'related_posts_area', true )
		&& ( ! is_singular( 'jetpack-portfolio' ) || get_theme_mod( 'related_projects_area', true ) );
	$load_carousel = is_single() && ( $related_posts || is_child_theme() || is_customize_preview() );
	$load_carousel = apply_filters( 'shapely_load_owl_carousel', $load_carousel );
	if ( $load_carousel || is_single() ) {
		// Plugins may still depend on these handles when the carousel is disabled.
		wp_register_script( 'shapely-owl-carousel', $uri . '/assets/js/owl-carousel/owl.carousel.min.js', array( 'jquery', 'shapely-jquery-compat' ), '2.3.4', true );
		wp_register_style( 'shapely-owl-carousel', $uri . '/assets/js/owl-carousel/owl.carousel.min.css', array(), '2.3.4' );
		wp_register_style( 'shapely-owl-carousel-theme', $uri . '/assets/js/owl-carousel/owl.theme.default.css', array(), '2.3.4' );
	}
	if ( $load_carousel ) {
		wp_enqueue_script( 'shapely-owl-carousel' );
		wp_enqueue_style( 'shapely-owl-carousel' );
		wp_enqueue_style( 'shapely-owl-carousel-theme' );
	}

	// Core reserves space for the photographic starters. Other templates keep imagesLoaded.
	$dependencies = array( 'jquery', 'imagesloaded' );
	if ( ! $load_slider && is_page_template( 'page-templates/template-blocks.php' ) && isset( $content ) && str_contains( $content, 'shapely-photo ' ) ) {
		$dependencies = array( 'jquery' );
	}

	wp_enqueue_script(
		'shapely-scripts',
		$uri . '/assets/js/shapely-scripts.js',
		$dependencies,
		SHAPELY_VERSION,
		true
	);

	/**
	 * @since 1.2.2
	 */
	wp_localize_script(
		'shapely-scripts',
		'ShapelyAdminObject',
		array(
			'sticky_header' => get_theme_mod( 'shapely_sticky_header', 1 ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'shapely_scripts' );

/*
 * Bootstrap the theme classes.
 *
 * The block that previously sat here re-required all nine inc/ files (already
 * loaded with require_once at the top of this file) and then instantiated
 * Shapely a second and third time -- once on `init` and once inside
 * shapely_init_plugins(). Each extra instance re-registered every admin hook
 * and spun up another Epsilon_Framework, so the customizer assets were
 * enqueued three times over.
 *
 * shapely_init_plugins() itself was dead: it looped $recommended_plugins
 * looking for a 'callback' key that no entry has ever defined.
 */

// Initialize the builder class
if ( class_exists( 'Shapely_Builder' ) ) {
	add_action(
		'after_setup_theme',
		function () {
			Shapely_Builder::get_instance();
		},
		5
	);
}

// Init the Shapely class (admin / customizer only -- see Shapely::__construct).
if ( class_exists( 'Shapely' ) ) {
	add_action(
		'init',
		function () {
			$GLOBALS['shapely'] = Shapely::get_instance();
		},
		0
	);
}
