<?php
/**
 * Main template fallback.
 *
 * @package Grok_News
 */

get_header();
get_template_part( 'template-parts/news', 'feed' );
get_footer();
