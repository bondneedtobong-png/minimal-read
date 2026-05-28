<?php
/**
 * Static page template
 *
 * @package MinimalRead
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'static-page' ); ?>>
		<header class="static-page__header container container--narrow">
			<h1 class="static-page__title"><?php the_title(); ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="static-page__featured">
				<?php the_post_thumbnail( 'minimal-read-featured', array( 'loading' => 'eager' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="static-page__content container container--narrow">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Страницы:', 'minimal-read' ),
					'after'  => '</div>',
				)
			);
			?>
		</div>
	</article>

	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="container container--narrow">';
		comments_template();
		echo '</div>';
	}
	?>
<?php endwhile; ?>

<?php
get_footer();
