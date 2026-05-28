<?php
/**
 * Footer template
 *
 * @package MinimalRead
 */
?>
</main>

<footer class="site-footer" role="contentinfo">
	<div class="container">
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="site-footer__widgets">
				<?php dynamic_sidebar( 'footer-1' ); ?>
			</div>
		<?php endif; ?>

		<div class="site-footer__bottom">
			<div class="site-footer__copy">
				<?php
				$footer_text = get_theme_mod( 'minimal_read_footer_text', sprintf( '© %s MinimalRead. Сделано с уважением к чтению.', date_i18n( 'Y' ) ) );
				echo wp_kses_post( $footer_text );
				?>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Меню в футере', 'minimal-read' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_class'     => 'footer-menu',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
