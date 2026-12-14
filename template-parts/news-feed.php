<?php
/**
 * News feed layout matching grok.com/news.
 *
 * @package Grok_News
 */

$parts    = grok_news_partition_posts();
$featured = $parts['featured'];
$cards    = $parts['cards'];
$list     = $parts['list'];
?>

<section class="gn-page-hero">
	<div class="gn-container">
		<div class="gn-eyebrow">
			<span class="gn-eyebrow__brand"><?php esc_html_e( 'Grok', 'grok-news' ); ?></span>
			<span class="gn-eyebrow__sep"><?php esc_html_e( 'News', 'grok-news' ); ?></span>
		</div>

		<div class="gn-page-hero__grid">
			<div class="gn-page-hero__title-wrap">
				<h1 class="gn-page-hero__title">
					<?php
					echo wp_kses(
						__( "What's new<br /> in Grok.", 'grok-news' ),
						array( 'br' => array() )
					);
					?>
				</h1>
			</div>
			<div class="gn-page-hero__lede-wrap">
				<p class="gn-page-hero__lede">
					<strong><?php esc_html_e( 'News and updates for Grok.', 'grok-news' ); ?></strong>
					<span><?php esc_html_e( 'New features, releases and integrations across Grok, Imagine, Voice, Build and Bot.', 'grok-news' ); ?></span>
				</p>
			</div>
			<div class="gn-page-hero__ctas">
				<a class="gn-btn gn-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Try Grok', 'grok-news' ); ?>
				</a>
				<a class="gn-btn gn-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Release notes', 'grok-news' ); ?>
				</a>
			</div>
		</div>

		<?php if ( $featured ) : ?>
			<?php
			$GLOBALS['post'] = $featured; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $featured );
			get_template_part( 'template-parts/content', 'featured' );
			?>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) ) : ?>
			<ul class="gn-cards">
				<?php foreach ( $cards as $card_post ) : ?>
					<?php
					$GLOBALS['post'] = $card_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $card_post );
					get_template_part( 'template-parts/content', 'card' );
					?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! empty( $list ) ) : ?>
			<ul class="gn-list">
				<?php foreach ( $list as $list_post ) : ?>
					<?php
					$GLOBALS['post'] = $list_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $list_post );
					get_template_part( 'template-parts/content', 'list' );
					?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! $featured && empty( $cards ) && empty( $list ) ) : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>

		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Newer', 'grok-news' ),
				'next_text' => __( 'Older', 'grok-news' ),
				'class'     => 'gn-pagination',
			)
		);
		wp_reset_postdata();
		?>
	</div>
</section>
