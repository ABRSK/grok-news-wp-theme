<?php
/**
 * Dense news list row.
 *
 * @package Grok_News
 */

$post_id = get_the_ID();
?>
<li class="gn-list__item">
	<article <?php post_class(); ?>>
		<a class="gn-list__link" href="<?php the_permalink(); ?>">
			<time class="gn-list__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
				<?php echo esc_html( grok_news_date() ); ?>
			</time>
			<span class="gn-list__main">
				<span class="gn-list__cat"><?php echo esc_html( grok_news_category_label( $post_id ) ); ?></span>
				<span class="gn-list__title"><?php the_title(); ?></span>
				<?php if ( has_excerpt() || get_the_content() ) : ?>
					<span class="gn-list__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
				<?php endif; ?>
			</span>
			<span class="gn-list__read"><?php echo esc_html( grok_news_read_label() ); ?></span>
		</a>
	</article>
</li>
