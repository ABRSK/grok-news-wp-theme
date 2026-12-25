<?php
/**
 * Grok News theme functions.
 *
 * @package Grok_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GROK_NEWS_VERSION', '1.2.11' );

require get_template_directory() . '/inc/customizer.php';

/**
 * Theme setup.
 */
function grok_news_setup() {
	load_theme_textdomain( 'grok-news', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 68,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary'   => __( 'Primary', 'grok-news' ),
			'footer'    => __( 'Footer', 'grok-news' ),
			'footer-cta' => __( 'Footer CTAs', 'grok-news' ),
		)
	);

	add_image_size( 'grok-featured', 1280, 672, true );
	add_image_size( 'grok-card', 800, 420, true );
}
add_action( 'after_setup_theme', 'grok_news_setup' );

/**
 * Enqueue styles and scripts.
 */
function grok_news_assets() {
	$uri = get_template_directory_uri();
	$ver = GROK_NEWS_VERSION;

	wp_enqueue_style(
		'grok-news-theme',
		$uri . '/assets/css/theme.css',
		array(),
		$ver
	);

	wp_enqueue_script(
		'grok-news-theme',
		$uri . '/assets/js/theme.js',
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'grok_news_assets' );

/**
 * Body classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function grok_news_body_classes( $classes ) {
	$classes[] = 'grok-com';
	$classes[] = 'grok-news-theme';
	return $classes;
}
add_filter( 'body_class', 'grok_news_body_classes' );

/**
 * Format dates like the reference: "14 Dec 2026".
 *
 * @param int|string|null $timestamp Timestamp or null for current post.
 * @return string
 */
function grok_news_date( $timestamp = null ) {
	if ( null === $timestamp ) {
		$timestamp = get_the_time( 'U' );
	}
	$timestamp = (int) $timestamp;
	return date_i18n( 'j M Y', $timestamp );
}

/**
 * Primary category label for a post (first category name).
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function grok_news_category_label( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$cats    = get_the_category( $post_id );
	if ( ! empty( $cats ) ) {
		return $cats[0]->name;
	}
	return __( 'News', 'grok-news' );
}

/**
 * Print post tags under single-post content. Renders nothing when untagged.
 *
 * @param int|null $post_id Post ID.
 */
function grok_news_the_tags( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$tags    = get_the_tags( $post_id );
	if ( empty( $tags ) || is_wp_error( $tags ) ) {
		return;
	}
	?>
	<nav class="gn-article__tags" aria-label="<?php esc_attr_e( 'Tags', 'grok-news' ); ?>">
		<ul class="gn-article__tag-list">
			<?php foreach ( $tags as $tag ) : ?>
				<li>
					<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" rel="tag">
						<?php echo esc_html( $tag->name ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Excerpt length for list rows.
 *
 * @param int $length Default length.
 * @return int
 */
function grok_news_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'grok_news_excerpt_length' );

/**
 * Excerpt more.
 *
 * @return string
 */
function grok_news_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'grok_news_excerpt_more' );

/**
 * Default primary menu items when no menu is assigned.
 */
function grok_news_fallback_primary_menu() {
	$items = array(
		array( __( 'Products', 'grok-news' ), home_url( '/' ) ),
		array( __( 'Business', 'grok-news' ), home_url( '/' ) ),
		array( __( 'Developer', 'grok-news' ), home_url( '/' ) ),
		array( __( 'Resources', 'grok-news' ), home_url( '/' ) ),
		array( __( 'Pricing', 'grok-news' ), home_url( '/' ) ),
		array( __( 'Contact Sales', 'grok-news' ), home_url( '/' ) ),
	);
	echo '<ul class="gn-nav__list">';
	foreach ( $items as $item ) {
		printf(
			'<li><a class="gn-nav__link" href="%s">%s</a></li>',
			esc_url( $item[1] ),
			esc_html( $item[0] )
		);
	}
	echo '</ul>';
}

/**
 * Custom nav walker attributes — keep markup simple via filter.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu args.
 * @return array
 */
function grok_news_nav_link_atts( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' gn-nav__link' : 'gn-nav__link';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'grok_news_nav_link_atts', 10, 3 );

/**
 * Count words in a Unicode string (Latin, Cyrillic, and other scripts).
 *
 * @param string $text Raw or HTML text.
 * @return int
 */
function grok_news_word_count( $text ) {
	$plain = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$plain = html_entity_decode( $plain, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$plain = trim( preg_replace( '/\s+/u', ' ', $plain ) );
	if ( '' === $plain ) {
		return 0;
	}
	if ( preg_match_all( '/[\p{L}\p{N}]+(?:[\'’\-][\p{L}\p{N}]+)*/u', $plain, $matches ) ) {
		return count( $matches[0] );
	}
	return 0;
}

/**
 * Read-time label from post word count (~200 words per minute).
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function grok_news_read_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = grok_news_word_count( $content );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	return trim( $minutes . ' ' . grok_news_read_time_label() );
}

/**
 * Split the main query into featured / cards / list for the news feed.
 *
 * @return array{featured: WP_Post|null, cards: WP_Post[], list: WP_Post[]}
 */
function grok_news_partition_posts() {
	global $wp_query;

	$posts = array();
	if ( $wp_query instanceof WP_Query && ! empty( $wp_query->posts ) ) {
		$posts = $wp_query->posts;
	}

	$featured = null;
	$cards    = array();
	$list     = array();

	if ( empty( $posts ) ) {
		return compact( 'featured', 'cards', 'list' );
	}

	// Prefer sticky posts for featured.
	$stickies = get_option( 'sticky_posts', array() );
	$stickies = is_array( $stickies ) ? array_map( 'intval', $stickies ) : array();

	$ordered = array();
	foreach ( $posts as $post ) {
		if ( in_array( (int) $post->ID, $stickies, true ) ) {
			array_unshift( $ordered, $post );
		} else {
			$ordered[] = $post;
		}
	}
	// Deduplicate while preserving order.
	$seen    = array();
	$unique  = array();
	foreach ( $ordered as $post ) {
		if ( isset( $seen[ $post->ID ] ) ) {
			continue;
		}
		$seen[ $post->ID ] = true;
		$unique[]          = $post;
	}

	$featured = array_shift( $unique );
	$cards    = array_splice( $unique, 0, grok_news_feed_card_count() );
	$list     = array_splice( $unique, 0, grok_news_feed_list_count() );

	return compact( 'featured', 'cards', 'list' );
}

/**
 * Size the blog index query to featured + cards + list.
 *
 * @param WP_Query $query Query.
 */
function grok_news_feed_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', grok_news_feed_posts_per_page() );
	}
}
add_action( 'pre_get_posts', 'grok_news_feed_query' );
