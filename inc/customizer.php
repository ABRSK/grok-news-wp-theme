<?php
/**
 * Theme Customizer — news hero copy, article labels, and feed counts.
 *
 * @package Grok_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default hero strings (match previous hard-coded copy).
 *
 * @return array<string, string>
 */
function grok_news_hero_defaults() {
	return array(
		'eyebrow_brand'   => __( 'Grok', 'grok-news' ),
		'eyebrow_label'   => __( 'News', 'grok-news' ),
		'title'           => __( "What's new\nin Grok.", 'grok-news' ),
		'lede_strong'     => __( 'News and updates for Grok.', 'grok-news' ),
		'lede_secondary'  => __( 'New features, releases and integrations across Grok, Imagine, Voice, Build and Bot.', 'grok-news' ),
		'cta_primary_label'   => __( 'Try Grok', 'grok-news' ),
		'cta_primary_url'     => '',
		'cta_secondary_label' => __( 'Release notes', 'grok-news' ),
		'cta_secondary_url'   => '',
	);
}

/**
 * Theme mod with default fallback.
 *
 * @param string $key Setting key without prefix.
 * @return string
 */
function grok_news_get_hero_mod( $key ) {
	$defaults = grok_news_hero_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'grok_news_hero_' . $key, $default );
	return is_string( $value ) ? $value : $default;
}

/**
 * Register Customizer section and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function grok_news_customize_register( $wp_customize ) {
	$defaults = grok_news_hero_defaults();

	$wp_customize->add_section(
		'grok_news_hero',
		array(
			'title'       => __( 'News Hero', 'grok-news' ),
			'description' => __( 'Edit the “What’s new…” block on the news feed.', 'grok-news' ),
			'priority'    => 30,
		)
	);

	$text_settings = array(
		'eyebrow_brand'        => array( __( 'Eyebrow brand', 'grok-news' ), 'text' ),
		'eyebrow_label'        => array( __( 'Eyebrow label', 'grok-news' ), 'text' ),
		'lede_strong'         => array( __( 'Lede (emphasized)', 'grok-news' ), 'text' ),
		'lede_secondary'      => array( __( 'Lede (secondary)', 'grok-news' ), 'textarea' ),
		'cta_primary_label'   => array( __( 'Primary button label', 'grok-news' ), 'text' ),
		'cta_secondary_label' => array( __( 'Secondary button label', 'grok-news' ), 'text' ),
	);

	foreach ( $text_settings as $key => $meta ) {
		$label      = $meta[0];
		$type       = $meta[1];
		$setting_id = 'grok_news_hero_' . $key;
		$sanitize   = ( 'textarea' === $type ) ? 'grok_news_sanitize_multiline_text' : 'sanitize_text_field';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'grok_news_hero',
				'type'    => $type,
			)
		);
	}

	$wp_customize->add_setting(
		'grok_news_hero_title',
		array(
			'default'           => $defaults['title'],
			'sanitize_callback' => 'grok_news_sanitize_multiline_text',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_hero_title',
		array(
			'label'       => __( 'Headline', 'grok-news' ),
			'description' => __( 'Use a line break where the title should wrap (e.g. after “What’s new”).', 'grok-news' ),
			'section'     => 'grok_news_hero',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_section(
		'grok_news_article',
		array(
			'title'       => __( 'Article', 'grok-news' ),
			'description' => __( 'Labels shown on posts and the featured story.', 'grok-news' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_setting(
		'grok_news_read_time_label',
		array(
			'default'           => grok_news_read_time_label_default(),
			'sanitize_callback' => 'grok_news_sanitize_read_time_label',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_read_time_label',
		array(
			'label'       => __( 'Reading time label', 'grok-news' ),
			'description' => __( 'Shown after the minute count, for example “min read” or “минут чтения”.', 'grok-news' ),
			'section'     => 'grok_news_article',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'grok_news_read_label',
		array(
			'default'           => grok_news_read_label_default(),
			'sanitize_callback' => 'grok_news_sanitize_read_label',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_read_label',
		array(
			'label'       => __( 'Read label', 'grok-news' ),
			'description' => __( 'Shown on homepage list rows, for example “Read” or “Читать”.', 'grok-news' ),
			'section'     => 'grok_news_article',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'grok_news_read_post_label',
		array(
			'default'           => grok_news_read_post_label_default(),
			'sanitize_callback' => 'grok_news_sanitize_read_post_label',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_read_post_label',
		array(
			'label'       => __( 'Read the post label', 'grok-news' ),
			'description' => __( 'Shown on the featured story, for example “Read the post” or “Читать статью”.', 'grok-news' ),
			'section'     => 'grok_news_article',
			'type'        => 'text',
		)
	);

	$wp_customize->add_section(
		'grok_news_feed',
		array(
			'title'       => __( 'News feed', 'grok-news' ),
			'description' => __( 'How many posts appear under the featured story on the homepage.', 'grok-news' ),
			'priority'    => 32,
		)
	);

	$wp_customize->add_setting(
		'grok_news_feed_card_count',
		array(
			'default'           => 3,
			'sanitize_callback' => 'grok_news_sanitize_feed_card_count',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_feed_card_count',
		array(
			'label'       => __( 'Image cards', 'grok-news' ),
			'description' => __( 'Number of image cards below the featured story. Multiples of 3 only.', 'grok-news' ),
			'section'     => 'grok_news_feed',
			'type'        => 'select',
			'choices'     => array(
				3 => '3',
				6 => '6',
				9 => '9',
			),
		)
	);

	$wp_customize->add_setting(
		'grok_news_feed_list_count',
		array(
			'default'           => 4,
			'sanitize_callback' => 'grok_news_sanitize_feed_list_count',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'grok_news_feed_list_count',
		array(
			'label'       => __( 'List posts', 'grok-news' ),
			'description' => __( 'Number of text-only posts under the image cards. Enter 0–50.', 'grok-news' ),
			'section'     => 'grok_news_feed',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 50,
				'step' => 1,
			),
		)
	);

	$url_settings = array(
		'cta_primary_url'   => __( 'Primary button URL', 'grok-news' ),
		'cta_secondary_url' => __( 'Secondary button URL', 'grok-news' ),
	);

	foreach ( $url_settings as $key => $label ) {
		$setting_id = 'grok_news_hero_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $label,
				'description' => __( 'Leave empty to use the site home URL.', 'grok-news' ),
				'section'     => 'grok_news_hero',
				'type'        => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'grok_news_customize_register' );

/**
 * Allowed image-card counts on the news feed.
 *
 * @return int[]
 */
function grok_news_feed_card_choices() {
	return array( 3, 6, 9 );
}

/**
 * Sanitize image-card count to 3, 6, or 9.
 *
 * @param mixed $value Raw value.
 * @return int
 */
function grok_news_sanitize_feed_card_count( $value ) {
	$value = (int) $value;
	return in_array( $value, grok_news_feed_card_choices(), true ) ? $value : 3;
}

/**
 * Image-card count from the Customizer.
 *
 * @return int
 */
function grok_news_feed_card_count() {
	return grok_news_sanitize_feed_card_count( get_theme_mod( 'grok_news_feed_card_count', 3 ) );
}

/**
 * Maximum list posts allowed on one news-feed page.
 *
 * @return int
 */
function grok_news_feed_list_count_max() {
	return 50;
}

/**
 * Sanitize list-post count to 0–50.
 *
 * @param mixed $value Raw value.
 * @return int
 */
function grok_news_sanitize_feed_list_count( $value ) {
	$value = (int) $value;
	if ( $value < 0 ) {
		return 0;
	}
	$max = grok_news_feed_list_count_max();
	if ( $value > $max ) {
		return $max;
	}
	return $value;
}

/**
 * List-post count from the Customizer.
 *
 * @return int
 */
function grok_news_feed_list_count() {
	return grok_news_sanitize_feed_list_count( get_theme_mod( 'grok_news_feed_list_count', 4 ) );
}

/**
 * Posts needed for featured + cards + list on one feed page.
 *
 * @return int
 */
function grok_news_feed_posts_per_page() {
	return 1 + grok_news_feed_card_count() + grok_news_feed_list_count();
}

/**
 * Default reading-time suffix.
 *
 * @return string
 */
function grok_news_read_time_label_default() {
	return __( 'min read', 'grok-news' );
}

/**
 * Sanitize the reading-time suffix; empty falls back to the default.
 *
 * @param string $value Raw value.
 * @return string
 */
function grok_news_sanitize_read_time_label( $value ) {
	$value = sanitize_text_field( is_string( $value ) ? $value : '' );
	return '' === $value ? grok_news_read_time_label_default() : $value;
}

/**
 * Reading-time suffix from the Customizer.
 *
 * @return string
 */
function grok_news_read_time_label() {
	$default = grok_news_read_time_label_default();
	$value   = get_theme_mod( 'grok_news_read_time_label', $default );
	$value   = is_string( $value ) ? trim( $value ) : '';
	return '' === $value ? $default : $value;
}

/**
 * Default homepage list “Read” label.
 *
 * @return string
 */
function grok_news_read_label_default() {
	return __( 'Read', 'grok-news' );
}

/**
 * Sanitize the Read label; empty falls back to the default.
 *
 * @param string $value Raw value.
 * @return string
 */
function grok_news_sanitize_read_label( $value ) {
	$value = sanitize_text_field( is_string( $value ) ? $value : '' );
	return '' === $value ? grok_news_read_label_default() : $value;
}

/**
 * Read label from the Customizer.
 *
 * @return string
 */
function grok_news_read_label() {
	$default = grok_news_read_label_default();
	$value   = get_theme_mod( 'grok_news_read_label', $default );
	$value   = is_string( $value ) ? trim( $value ) : '';
	return '' === $value ? $default : $value;
}

/**
 * Default featured-story “Read the post” label.
 *
 * @return string
 */
function grok_news_read_post_label_default() {
	return __( 'Read the post', 'grok-news' );
}

/**
 * Sanitize the featured Read the post label; empty falls back to the default.
 *
 * @param string $value Raw value.
 * @return string
 */
function grok_news_sanitize_read_post_label( $value ) {
	$value = sanitize_text_field( is_string( $value ) ? $value : '' );
	return '' === $value ? grok_news_read_post_label_default() : $value;
}

/**
 * Featured-story Read the post label from the Customizer.
 *
 * @return string
 */
function grok_news_read_post_label() {
	$default = grok_news_read_post_label_default();
	$value   = get_theme_mod( 'grok_news_read_post_label', $default );
	$value   = is_string( $value ) ? trim( $value ) : '';
	return '' === $value ? $default : $value;
}

/**
 * Sanitize multiline Customizer text; keep real newlines.
 *
 * @param string $value Raw value.
 * @return string
 */
function grok_news_sanitize_multiline_text( $value ) {
	$value = is_string( $value ) ? $value : '';
	$value = sanitize_textarea_field( $value );
	$value = str_replace( array( "\r\n", "\r" ), "\n", $value );
	return trim( $value );
}

/**
 * Resolve CTA URL (empty → home).
 *
 * @param string $key cta_primary_url|cta_secondary_url.
 * @return string
 */
function grok_news_hero_cta_url( $key ) {
	$url = grok_news_get_hero_mod( $key );
	$url = is_string( $url ) ? trim( $url ) : '';
	if ( '' === $url ) {
		return home_url( '/' );
	}
	return $url;
}

/**
 * Turn stored newlines into escaped HTML with <br>.
 *
 * @param string $text Plain text (may contain newlines).
 * @return string Escaped HTML.
 */
function grok_news_multiline_html( $text ) {
	$text = is_string( $text ) ? $text : '';
	$text = str_replace( array( "\r\n", "\r" ), "\n", $text );
	$text = trim( $text );
	if ( '' === $text ) {
		return '';
	}
	return nl2br( esc_html( $text ), false );
}

/**
 * Headline HTML with <br> for line breaks.
 *
 * @return string Escaped HTML.
 */
function grok_news_hero_title_html() {
	$title = grok_news_get_hero_mod( 'title' );
	$html  = grok_news_multiline_html( $title );
	if ( '' === $html ) {
		$html = grok_news_multiline_html( grok_news_hero_defaults()['title'] );
	}
	return $html;
}
