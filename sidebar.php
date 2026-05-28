<?php
/**
 * Sidebar template
 *
 * @package MinimalRead
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Сайдбар', 'minimal-read' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
