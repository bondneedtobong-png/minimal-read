<?php
/**
 * Enqueue scripts and styles
 *
 * @package MinimalRead
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function minimal_read_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style(
		'minimal-read-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:ital,wght@0,400;0,700;0,900;1,400&family=Playfair+Display:wght@700;900&family=Lora:ital,wght@0,400;0,700;1,400&display=swap',
		array(),
		MINIMAL_READ_VERSION
	);

	// Theme stylesheet header
	wp_enqueue_style(
		'minimal-read-style',
		get_stylesheet_uri(),
		array(),
		MINIMAL_READ_VERSION
	);

	// Main styles
	wp_enqueue_style(
		'minimal-read-main',
		MINIMAL_READ_URI . '/assets/css/main.css',
		array( 'minimal-read-style' ),
		MINIMAL_READ_VERSION
	);

	// Inline CSS variables from Customizer
	$accent          = get_theme_mod( 'minimal_read_accent_color', '#ff5b3a' );
	$heading_font    = get_theme_mod( 'minimal_read_heading_font', 'Merriweather' );
	$heading_font_stack = minimal_read_font_stack( $heading_font );

	$custom_css = ":root{--accent:{$accent};--font-heading:{$heading_font_stack};}";
	wp_add_inline_style( 'minimal-read-main', $custom_css );

	// Theme switcher and lazy load
	wp_enqueue_script(
		'minimal-read-app',
		MINIMAL_READ_URI . '/assets/js/app.js',
		array(),
		MINIMAL_READ_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'minimal_read_enqueue_assets' );

/**
 * Map heading font choice to a CSS font-family stack
 *
 * @param string $font Font key.
 */
function minimal_read_font_stack( $font ) {
	switch ( $font ) {
		case 'Playfair Display':
			return "'Playfair Display', Georgia, serif";
		case 'Lora':
			return "'Lora', Georgia, serif";
		case 'Inter':
			return "'Inter', system-ui, -apple-system, sans-serif";
		case 'Merriweather':
		default:
			return "'Merriweather', Georgia, serif";
	}
}
