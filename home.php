<?php
/**
 * Blog posts index — news feed.
 *
 * @package Grok_News
 */

get_header();
get_template_part( 'template-parts/news', 'feed' );
get_footer();
