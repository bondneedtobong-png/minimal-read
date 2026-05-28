<?php
/**
 * Archive template — categories, tags, authors, dates
 *
 * @package MinimalRead
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<h1 class="page-header__title"><?php the_archive_title(); ?></h1>
		<?php
		$description = get_the_archive_description();
		if ( $description ) :
			?>
			<div class="page-header__subtitle"><?php echo wp_kses_post( $description ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'is_first' => 0 === $wp_query->current_post ) );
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
			<h2><?php esc_html_e( 'Ничего не найдено', 'minimal-read' ); ?></h2>
			<p><?php esc_html_e( 'В этой рубрике пока пусто.', 'minimal-read' ); ?></p>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
