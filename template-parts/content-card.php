<?php
/**
 * Secondary news card.
 *
 * @package Grok_News
 */

$post_id = get_the_ID();
?>
<li>
	<article <?php post_class(); ?>>
		<a class="gn-card" href="<?php the_permalink(); ?>">
			<span class="gn-card__media<?php echo has_post_thumbnail() ? '' : ' gn-card__media--placeholder'; ?>">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail(
						'grok-card',
						array(
							'alt' => the_title_attribute( array( 'echo' => false ) ),
						)
					);
				}
				?>
			</span>
			<p class="gn-card__meta">
				<span class="gn-card__cat"><?php echo esc_html( grok_news_category_label( $post_id ) ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( grok_news_date() ); ?></time>
			</p>
			<h3 class="gn-card__title"><?php the_title(); ?></h3>
		</a>
	</article>
</li>
