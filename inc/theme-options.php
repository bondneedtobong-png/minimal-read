<?php
/**
 * Theme options and ACF integration
 *
 * @package MinimalRead
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register ACF fields if ACF is active. This is optional — the theme works
 * fine without ACF, using only the native Block Editor.
 */
function minimal_read_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_minimal_read_post_options',
			'title'  => 'MinimalRead — настройки поста',
			'fields' => array(
				array(
					'key'           => 'field_minimal_read_subtitle',
					'label'         => 'Подзаголовок',
					'name'          => 'minimal_read_subtitle',
					'type'          => 'text',
					'instructions'  => 'Короткий подзаголовок, который покажется под основным заголовком на странице поста.',
				),
				array(
					'key'           => 'field_minimal_read_hide_featured',
					'label'         => 'Скрыть обложку на single странице',
					'name'          => 'minimal_read_hide_featured',
					'type'          => 'true_false',
					'ui'            => 1,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'minimal_read_register_acf_fields' );

/**
 * Helper to fetch ACF subtitle safely whether ACF is active or not.
 *
 * @param int|null $post_id Post ID.
 */
function minimal_read_get_subtitle( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return (string) get_field( 'minimal_read_subtitle', $post_id );
	}
	return (string) get_post_meta( $post_id, 'minimal_read_subtitle', true );
}

/**
 * Whether the featured image should be hidden on single view.
 *
 * @param int|null $post_id Post ID.
 */
function minimal_read_hide_featured( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return (bool) get_field( 'minimal_read_hide_featured', $post_id );
	}
	return (bool) get_post_meta( $post_id, 'minimal_read_hide_featured', true );
}
