<?php
/**
 * MinimalRead theme functions and definitions
 *
 * @package MinimalRead
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MINIMAL_READ_VERSION', '1.0.0' );
define( 'MINIMAL_READ_DIR', get_template_directory() );
define( 'MINIMAL_READ_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function minimal_read_setup() {
	load_theme_textdomain( 'minimal-read', MINIMAL_READ_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Основное меню (в шапке)', 'minimal-read' ),
			'footer'  => __( 'Меню в футере', 'minimal-read' ),
		)
	);

	add_image_size( 'minimal-read-featured', 1600, 900, true );
	add_image_size( 'minimal-read-card', 800, 480, true );
}
add_action( 'after_setup_theme', 'minimal_read_setup' );

/**
 * Set content width
 */
function minimal_read_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'minimal_read_content_width', 720 );
}
add_action( 'after_setup_theme', 'minimal_read_content_width', 0 );

/**
 * Register widget area
 */
function minimal_read_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Сайдбар', 'minimal-read' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Виджеты в сайдбаре', 'minimal-read' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Футер', 'minimal-read' ),
			'id'            => 'footer-1',
			'description'   => __( 'Виджеты в футере', 'minimal-read' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'minimal_read_widgets_init' );

require_once MINIMAL_READ_DIR . '/inc/enqueue.php';
require_once MINIMAL_READ_DIR . '/inc/customizer.php';
require_once MINIMAL_READ_DIR . '/inc/theme-options.php';

/**
 * Compute reading time (200 words per minute) and cache in post meta
 *
 * @param int $post_id Post ID.
 */
function minimal_read_calculate_reading_time( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! $post || 'post' !== $post->post_type ) {
		return;
	}

	$content    = wp_strip_all_tags( $post->post_content );
	$word_count = str_word_count( $content );
	if ( 0 === $word_count ) {
		$word_count = mb_strlen( $content ) / 5; // примерная оценка для кириллицы
	}
	$minutes = max( 1, (int) ceil( $word_count / 200 ) );
	update_post_meta( $post_id, '_minimal_read_reading_time', $minutes );
}
add_action( 'save_post', 'minimal_read_calculate_reading_time' );

/**
 * Return reading time string for a post
 *
 * @param int|null $post_id Post ID.
 */
function minimal_read_get_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$time    = (int) get_post_meta( $post_id, '_minimal_read_reading_time', true );

	if ( ! $time ) {
		minimal_read_calculate_reading_time( $post_id );
		$time = (int) get_post_meta( $post_id, '_minimal_read_reading_time', true );
	}

	/* translators: %d: reading time in minutes */
	return sprintf( _n( '%d мин чтения', '%d мин чтения', $time, 'minimal-read' ), $time );
}

/**
 * Return excerpt of first paragraph for cards
 *
 * @param int|null $post_id Post ID.
 */
function minimal_read_get_first_paragraph( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$post    = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}

	$content = apply_filters( 'the_content', $post->post_content );
	if ( preg_match( '/<p[^>]*>(.*?)<\/p>/is', $content, $matches ) ) {
		return wp_trim_words( wp_strip_all_tags( $matches[1] ), 35, '…' );
	}

	return get_the_excerpt( $post_id );
}

/**
 * Custom excerpt length
 *
 * @param int $length Default length.
 */
function minimal_read_excerpt_length( $length ) {
	return 35;
}
add_filter( 'excerpt_length', 'minimal_read_excerpt_length' );

/**
 * Custom excerpt more
 */
function minimal_read_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'minimal_read_excerpt_more' );

/**
 * Pingback header
 */
function minimal_read_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'minimal_read_pingback_header' );

/**
 * Body class
 *
 * @param array $classes Body classes.
 */
function minimal_read_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	if ( get_theme_mod( 'minimal_read_show_theme_toggle', true ) ) {
		$classes[] = 'has-theme-toggle';
	}

	return $classes;
}
add_filter( 'body_class', 'minimal_read_body_classes' );

/**
 * Related posts query
 *
 * @param int $post_id Post ID.
 */
function minimal_read_get_related_posts( $post_id ) {
	$categories = wp_get_post_categories( $post_id );

	$args = array(
		'post__not_in'   => array( $post_id ),
		'posts_per_page' => 3,
		'ignore_sticky_posts' => 1,
		'orderby'        => 'rand',
	);

	if ( ! empty( $categories ) ) {
		$args['category__in'] = $categories;
	}

	return new WP_Query( $args );
}
