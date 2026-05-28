<?php
/**
 * 404 not found template
 *
 * @package MinimalRead
 */

get_header();
?>

<div class="container container--narrow">
	<section class="error-404">
		<h1 class="error-404__code">404</h1>
		<h2 class="error-404__title"><?php esc_html_e( 'Страница не найдена', 'minimal-read' ); ?></h2>
		<p class="error-404__text"><?php esc_html_e( 'Кажется, такого адреса у нас нет. Попробуйте поиск или вернитесь на главную.', 'minimal-read' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На главную', 'minimal-read' ); ?></a></p>
	</section>
</div>

<?php
get_footer();
