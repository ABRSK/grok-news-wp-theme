<?php
/**
 * Single post.
 *
 * @package Grok_News
 */

get_header();
?>

<?php while ( have_posts() ) : ?>
	<?php the_post(); ?>
	<article <?php post_class( 'gn-article' ); ?>>
		<header class="gn-article__header">
			<div class="gn-container">
				<p class="gn-article__meta">
					<span class="gn-featured__cat"><?php echo esc_html( grok_news_category_label() ); ?></span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( grok_news_date() ); ?></time>
					<span><?php echo esc_html( grok_news_read_time() ); ?></span>
				</p>
				<h1 class="gn-article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="gn-article__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="gn-container">
				<figure class="gn-article__hero">
					<?php
					the_post_thumbnail(
						'grok-featured',
						array(
							'alt' => the_title_attribute( array( 'echo' => false ) ),
						)
					);
					?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="gn-container">
			<div class="gn-prose">
				<?php the_content(); ?>
			</div>
			<?php grok_news_the_tags(); ?>
		</div>
	</article>
<?php endwhile; ?>

<?php
get_footer();
