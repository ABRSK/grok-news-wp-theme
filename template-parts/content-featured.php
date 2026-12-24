<?php
/**
 * Featured story card.
 *
 * @package Grok_News
 */

$post_id = get_the_ID();
?>
<article <?php post_class( 'gn-featured' ); ?>>
	<a class="gn-featured__link" href="<?php the_permalink(); ?>">
		<span class="gn-featured__media<?php echo has_post_thumbnail() ? '' : ' gn-featured__media--placeholder'; ?>">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail(
					'grok-featured',
					array(
						'alt' => the_title_attribute( array( 'echo' => false ) ),
					)
				);
			}
			?>
		</span>
		<span class="gn-featured__body">
			<p class="gn-featured__meta">
				<span class="gn-featured__cat"><?php echo esc_html( grok_news_category_label( $post_id ) ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( grok_news_date() ); ?></time>
				<span><?php echo esc_html( grok_news_read_time( $post_id ) ); ?></span>
			</p>
			<h2 class="gn-featured__title"><?php the_title(); ?></h2>
			<?php if ( has_excerpt() || get_the_content() ) : ?>
				<p class="gn-featured__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
			<?php endif; ?>
			<span class="gn-featured__read"><?php echo esc_html( grok_news_read_post_label() ); ?></span>
		</span>
	</a>
</article>
