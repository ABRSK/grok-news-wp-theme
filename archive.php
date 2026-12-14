<?php
/**
 * Archives.
 *
 * @package Grok_News
 */

get_header();
?>

<header class="gn-page-head">
	<div class="gn-container">
		<div class="gn-eyebrow">
			<span class="gn-eyebrow__brand"><?php esc_html_e( 'Grok', 'grok-news' ); ?></span>
			<span class="gn-eyebrow__sep"><?php esc_html_e( 'Archive', 'grok-news' ); ?></span>
		</div>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p class="gn-page-hero__lede" style="margin-top:1rem;color:hsl(var(--secondary))">', '</p>' ); ?>
	</div>
</header>

<div class="gn-container" style="padding-bottom:4rem">
	<?php if ( have_posts() ) : ?>
		<ul class="gn-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'list' );
			endwhile;
			?>
		</ul>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Newer', 'grok-news' ),
				'next_text' => __( 'Older', 'grok-news' ),
			)
		);
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>

<?php
get_footer();
