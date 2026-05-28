<?php
/**
 * Search results template
 *
 * @package MinimalRead
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<h1 class="page-header__title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Результаты поиска: %s', 'minimal-read' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'is_first' => false ) );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'prev_text' => __( '← Назад', 'minimal-read' ),
				'next_text' => __( 'Дальше →', 'minimal-read' ),
			)
		);
		?>
	<?php else : ?>
		<section class="no-results">
			<h2><?php esc_html_e( 'Ничего не нашлось', 'minimal-read' ); ?></h2>
			<p><?php esc_html_e( 'Попробуйте другой запрос.', 'minimal-read' ); ?></p>
			<?php get_search_form(); ?>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
