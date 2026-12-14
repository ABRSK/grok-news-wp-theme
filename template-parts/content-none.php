<?php
/**
 * No results.
 *
 * @package Grok_News
 */
?>
<section class="gn-empty">
	<div class="gn-container">
		<h2><?php esc_html_e( 'Nothing found', 'grok-news' ); ?></h2>
		<p><?php esc_html_e( 'Try another search or browse the latest posts from the home page.', 'grok-news' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>
