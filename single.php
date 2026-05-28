<?php
/**
 * Single post template
 *
 * @package MinimalRead
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
		<header class="single-post__header container container--narrow">
			<?php
			$categories = get_the_category();
			if ( ! empty( $categories ) ) :
				$cat = $categories[0];
				?>
				<a class="single-post__category" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endif; ?>

			<h1 class="single-post__title"><?php the_title(); ?></h1>

			<?php $subtitle = minimal_read_get_subtitle(); ?>
			<?php if ( $subtitle ) : ?>
				<p class="single-post__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<div class="single-post__meta">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 40, '', '', array( 'class' => 'single-post__avatar' ) ); ?>
				<div>
					<div class="single-post__author"><?php the_author(); ?></div>
					<div class="single-post__sub-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( minimal_read_get_reading_time() ); ?></span>
					</div>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() && ! minimal_read_hide_featured() ) : ?>
			<figure class="single-post__featured">
				<?php
				the_post_thumbnail(
					'minimal-read-featured',
					array(
						'loading' => 'eager',
						'alt'     => esc_attr( get_the_title() ),
					)
				);
				?>
				<?php $caption = get_the_post_thumbnail_caption(); ?>
				<?php if ( $caption ) : ?>
					<figcaption><?php echo esc_html( $caption ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="single-post__content container container--narrow">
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

		<footer class="single-post__footer container container--narrow">
			<?php
			$tags = get_the_tags();
			if ( $tags ) :
				?>
				<div class="single-post__tags">
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag">#<?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="single-post__author-card">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
				<div>
					<div class="single-post__author-name"><?php the_author(); ?></div>
					<?php $bio = get_the_author_meta( 'description' ); ?>
					<?php if ( $bio ) : ?>
						<p class="single-post__author-bio"><?php echo esc_html( $bio ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<section class="newsletter-cta" aria-labelledby="newsletter-title">
				<h2 id="newsletter-title" class="newsletter-cta__title"><?php esc_html_e( 'Понравился пост?', 'minimal-read' ); ?></h2>
				<p class="newsletter-cta__text"><?php esc_html_e( 'Подпишитесь на рассылку — раз в неделю присылаем самое стоящее на почту.', 'minimal-read' ); ?></p>
				<form class="newsletter-cta__form" action="#" method="post" onsubmit="event.preventDefault(); this.querySelector('.newsletter-cta__success').hidden = false; this.querySelector('input').value=''; return false;">
					<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Ваш e-mail', 'minimal-read' ); ?></label>
					<input id="newsletter-email" type="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'minimal-read' ); ?>">
					<button type="submit"><?php esc_html_e( 'Подписаться', 'minimal-read' ); ?></button>
					<p class="newsletter-cta__success" hidden><?php esc_html_e( 'Готово! (демо-форма без бэкенда)', 'minimal-read' ); ?></p>
				</form>
			</section>

			<?php
			$related = minimal_read_get_related_posts( get_the_ID() );
			if ( $related->have_posts() ) :
				?>
				<section class="related-posts" aria-labelledby="related-title">
					<h2 id="related-title" class="related-posts__title"><?php esc_html_e( 'Похожие посты', 'minimal-read' ); ?></h2>
					<div class="related-posts__grid">
						<?php while ( $related->have_posts() ) : $related->the_post(); ?>
							<article class="related-post">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>" class="related-post__media">
										<?php the_post_thumbnail( 'minimal-read-card', array( 'loading' => 'lazy' ) ); ?>
									</a>
								<?php endif; ?>
								<h3 class="related-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<div class="related-post__meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span aria-hidden="true">·</span>
									<span><?php echo esc_html( minimal_read_get_reading_time() ); ?></span>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
				</section>
				<?php
				wp_reset_postdata();
			endif;
			?>
		</footer>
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
