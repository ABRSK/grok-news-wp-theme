<?php
/**
 * Search form.
 *
 * @package Grok_News
 */
?>
<form class="gn-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="gn-search-field"><?php esc_html_e( 'Search for:', 'grok-news' ); ?></label>
	<input
		id="gn-search-field"
		type="search"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search news…', 'grok-news' ); ?>"
	/>
	<button class="gn-btn gn-btn--primary gn-btn--sm" type="submit">
		<?php esc_html_e( 'Search', 'grok-news' ); ?>
	</button>
</form>
