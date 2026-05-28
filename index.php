<?php
/**
 * Main template — homepage / blog index
 *
 * @package MinimalRead
 */

get_header();
?>

<div class="container">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="page-header">
			<h1 class="page-header__title"><?php single_post_title(); ?></h1>
		</header>
	<?php elseif ( ! is_paged() ) : ?>
		<header class="page-header">
			<h1 class="page-header__title"><?php bloginfo( 'name' ); ?></h1>
			<?php $description = get_bloginfo( 'description', 'display' ); ?>
			<?php if ( $description ) : ?>
				<p class="page-header__subtitle"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</header>
	<?php endif; ?>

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
			<h2><?php esc_html_e( 'Постов пока нет', 'minimal-read' ); ?></h2>
			<p><?php esc_html_e( 'Загляните позже — будут хорошие тексты.', 'minimal-read' ); ?></p>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
