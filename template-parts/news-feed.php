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

$eyebrow_brand  = grok_news_get_hero_mod( 'eyebrow_brand' );
$eyebrow_label  = grok_news_get_hero_mod( 'eyebrow_label' );
$lede_strong    = grok_news_get_hero_mod( 'lede_strong' );
$lede_secondary = grok_news_get_hero_mod( 'lede_secondary' );
$cta1_label     = grok_news_get_hero_mod( 'cta_primary_label' );
$cta2_label     = grok_news_get_hero_mod( 'cta_secondary_label' );
$cta1_url       = grok_news_hero_cta_url( 'cta_primary_url' );
$cta2_url       = grok_news_hero_cta_url( 'cta_secondary_url' );
?>

<section class="gn-page-hero">
	<div class="gn-container">
		<div class="gn-eyebrow">
			<span class="gn-eyebrow__brand"><?php echo esc_html( $eyebrow_brand ); ?></span>
			<span class="gn-eyebrow__sep"><?php echo esc_html( $eyebrow_label ); ?></span>
		</div>

		<div class="gn-page-hero__grid">
			<div class="gn-page-hero__title-wrap">
				<h1 class="gn-page-hero__title">
					<?php echo wp_kses( grok_news_hero_title_html(), array( 'br' => array() ) ); ?>
				</h1>
			</div>
			<div class="gn-page-hero__lede-wrap">
				<p class="gn-page-hero__lede">
					<?php if ( '' !== $lede_strong ) : ?>
						<strong><?php echo wp_kses( grok_news_multiline_html( $lede_strong ), array( 'br' => array() ) ); ?></strong>
					<?php endif; ?>
					<?php if ( '' !== $lede_secondary ) : ?>
						<span><?php echo wp_kses( grok_news_multiline_html( $lede_secondary ), array( 'br' => array() ) ); ?></span>
					<?php endif; ?>
				</p>
			</div>
			<?php if ( '' !== $cta1_label || '' !== $cta2_label ) : ?>
				<div class="gn-page-hero__ctas">
					<?php if ( '' !== $cta1_label ) : ?>
						<a class="gn-btn gn-btn--primary" href="<?php echo esc_url( $cta1_url ); ?>">
							<?php echo esc_html( $cta1_label ); ?>
						</a>
					<?php endif; ?>
					<?php if ( '' !== $cta2_label ) : ?>
						<a class="gn-btn gn-btn--ghost" href="<?php echo esc_url( $cta2_url ); ?>">
							<?php echo esc_html( $cta2_label ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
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
