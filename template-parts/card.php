<?php
/**
 * Post card for archive / index
 *
 * @package MinimalRead
 */

$is_first = isset( $args['is_first'] ) ? (bool) $args['is_first'] : false;
$card_class = $is_first ? 'post-card post-card--featured' : 'post-card';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $card_class ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php
			the_post_thumbnail(
				$is_first ? 'minimal-read-featured' : 'minimal-read-card',
				array(
					'loading' => 'lazy',
					'alt'     => esc_attr( get_the_title() ),
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="post-card__body">
		<div class="post-card__meta">
			<?php
			$categories = get_the_category();
			if ( ! empty( $categories ) ) :
				$cat = $categories[0];
				?>
				<a class="post-card__category" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endif; ?>
		</div>

		<h2 class="post-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="post-card__excerpt"><?php echo esc_html( minimal_read_get_first_paragraph() ); ?></p>

		<div class="post-card__footer">
			<span class="post-card__author">
				<?php
				/* translators: %s: author name */
				printf( esc_html__( '%s', 'minimal-read' ), esc_html( get_the_author() ) );
				?>
			</span>
			<span class="post-card__dot" aria-hidden="true">·</span>
			<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span class="post-card__dot" aria-hidden="true">·</span>
			<span class="post-card__reading-time"><?php echo esc_html( minimal_read_get_reading_time() ); ?></span>
		</div>
	</div>
</article>
