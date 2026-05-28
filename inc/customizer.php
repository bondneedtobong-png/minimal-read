<?php
/**
 * MinimalRead theme Customizer settings
 *
 * @package MinimalRead
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function minimal_read_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';

	// Section: MinimalRead Options
	$wp_customize->add_section(
		'minimal_read_options',
		array(
			'title'    => __( 'MinimalRead настройки', 'minimal-read' ),
			'priority' => 30,
		)
	);

	// Accent color
	$wp_customize->add_setting(
		'minimal_read_accent_color',
		array(
			'default'           => '#ff5b3a',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'minimal_read_accent_color',
			array(
				'label'    => __( 'Цвет акцента', 'minimal-read' ),
				'section'  => 'minimal_read_options',
				'settings' => 'minimal_read_accent_color',
			)
		)
	);

	// Heading font
	$wp_customize->add_setting(
		'minimal_read_heading_font',
		array(
			'default'           => 'Merriweather',
			'sanitize_callback' => 'minimal_read_sanitize_font',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'minimal_read_heading_font',
		array(
			'label'    => __( 'Шрифт заголовков', 'minimal-read' ),
			'section'  => 'minimal_read_options',
			'type'     => 'select',
			'choices'  => array(
				'Merriweather'      => 'Merriweather',
				'Playfair Display'  => 'Playfair Display',
				'Lora'              => 'Lora',
			),
		)
	);

	// Show theme toggle
	$wp_customize->add_setting(
		'minimal_read_show_theme_toggle',
		array(
			'default'           => true,
			'sanitize_callback' => 'minimal_read_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'minimal_read_show_theme_toggle',
		array(
			'label'    => __( 'Показывать переключатель тёмной/светлой темы', 'minimal-read' ),
			'section'  => 'minimal_read_options',
			'type'     => 'checkbox',
		)
	);

	// Footer text
	$wp_customize->add_setting(
		'minimal_read_footer_text',
		array(
			'default'           => sprintf( '© %s MinimalRead. Сделано с уважением к чтению.', date_i18n( 'Y' ) ),
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'minimal_read_footer_text',
		array(
			'label'    => __( 'Текст футера', 'minimal-read' ),
			'section'  => 'minimal_read_options',
			'type'     => 'textarea',
		)
	);
}
add_action( 'customize_register', 'minimal_read_customize_register' );

function minimal_read_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true === (bool) $checked ) ? true : false );
}

function minimal_read_sanitize_font( $value ) {
	$valid = array( 'Merriweather', 'Playfair Display', 'Lora' );
	return in_array( $value, $valid, true ) ? $value : 'Merriweather';
}
