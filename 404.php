<?php
/**
 * 404 template.
 *
 * @package Grok_News
 */

get_header();
?>

<header class="gn-page-head">
	<div class="gn-container">
		<div class="gn-eyebrow">
			<span class="gn-eyebrow__brand"><?php esc_html_e( 'Grok', 'grok-news' ); ?></span>
			<span class="gn-eyebrow__sep">404</span>
		</div>
		<h1><?php esc_html_e( 'Page not found.', 'grok-news' ); ?></h1>
		<p class="gn-page-hero__lede" style="margin-top:1rem">
			<span><?php esc_html_e( 'That URL doesn’t exist. Search the news feed or head home.', 'grok-news' ); ?></span>
		</p>
		<div class="gn-page-hero__ctas" style="margin-top:1.5rem">
			<a class="gn-btn gn-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to news', 'grok-news' ); ?>
			</a>
		</div>
		<?php get_search_form(); ?>
	</div>
</header>

<?php
get_footer();
