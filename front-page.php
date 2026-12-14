<?php
/**
 * Front page — always shows a news feed of recent posts.
 *
 * @package Grok_News
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$news_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) get_option( 'posts_per_page', 10 ),
		'paged'               => $paged,
		'ignore_sticky_posts' => false,
	)
);

$original_query       = $GLOBALS['wp_query'];
$GLOBALS['wp_query']  = $news_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

get_template_part( 'template-parts/news', 'feed' );

$GLOBALS['wp_query'] = $original_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
wp_reset_postdata();

get_footer();
