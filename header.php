<?php
/**
 * Header template.
 *
 * @package Grok_News
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
	(function () {
		try {
			var key = 'grok-news-color-scheme';
			var stored = localStorage.getItem(key);
			var scheme = (stored === 'light' || stored === 'dark')
				? stored
				: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
			var root = document.documentElement;
			root.classList.toggle('dark', scheme === 'dark');
			root.setAttribute('data-theme', scheme);
			root.style.colorScheme = scheme;
		} catch (e) {}
	})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="gn-shell">
	<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'grok-news' ); ?></a>

	<header class="gn-header" role="banner">
		<div class="gn-header__inner">
			<?php if ( has_custom_logo() ) : ?>
				<div class="gn-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a class="gn-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<svg width="34" height="32" viewBox="0 0 34 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M13.374 20.5407L24.4555 12.3506C24.9988 11.9491 25.7753 12.1057 26.0342 12.7294C27.3966 16.0185 26.7879 19.9712 24.0772 22.6851C21.3666 25.3989 17.595 25.9941 14.1477 24.6386L10.3818 26.3843C15.7832 30.0806 22.3422 29.1665 26.4409 25.0601C29.692 21.8051 30.6989 17.3683 29.7574 13.3673L29.7659 13.3758C28.4006 7.49809 30.1016 5.14871 33.5859 0.344576C33.6683 0.230667 33.7508 0.116757 33.8333 0L29.2482 4.59055V4.57631L13.3712 20.5436" fill="currentColor"></path>
						<path d="M11.0867 22.5312C7.20979 18.8234 7.87821 13.0852 11.1862 9.77618C13.6323 7.3271 17.64 6.32755 21.1385 7.79698L24.8959 6.05986C24.219 5.57005 23.3514 5.04322 22.3559 4.67301C17.8562 2.81914 12.469 3.7418 8.81115 7.40114C5.29271 10.9238 4.18626 16.3402 6.08628 20.9621C7.5056 24.4164 5.17893 26.8597 2.8352 29.3259C2.00465 30.2001 1.17126 31.0744 0.5 31.9999L11.0838 22.534" fill="currentColor"></path>
					</svg>
				</a>
			<?php endif; ?>

			<nav class="gn-nav gn-nav--desktop" aria-label="<?php esc_attr_e( 'Primary', 'grok-news' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'gn-nav__list',
						'fallback_cb'    => 'grok_news_fallback_primary_menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>

			<div class="gn-header__actions">
				<button
					class="gn-theme-toggle"
					type="button"
					aria-pressed="false"
					data-label-dark="<?php esc_attr_e( 'Switch to dark mode', 'grok-news' ); ?>"
					data-label-light="<?php esc_attr_e( 'Switch to light mode', 'grok-news' ); ?>"
					aria-label="<?php esc_attr_e( 'Switch color scheme', 'grok-news' ); ?>"
				>
					<svg class="gn-theme-toggle__icon gn-theme-toggle__icon--moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M21 14.3A8.5 8.5 0 0 1 9.7 3 7 7 0 1 0 21 14.3Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
					</svg>
					<svg class="gn-theme-toggle__icon gn-theme-toggle__icon--sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.75"/>
						<path d="M12 2.5v2.25M12 19.25V21.5M4.4 4.4l1.6 1.6M18 18l1.6 1.6M2.5 12H4.75M19.25 12H21.5M4.4 19.6l1.6-1.6M18 6l1.6-1.6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
					</svg>
				</button>
				<a class="gn-btn gn-btn--primary gn-btn--sm gn-header__try" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Try Grok', 'grok-news' ); ?>
				</a>
				<button
					class="gn-menu-toggle"
					type="button"
					aria-expanded="false"
					aria-controls="gn-mobile-nav"
					aria-label="<?php esc_attr_e( 'Open menu', 'grok-news' ); ?>"
				>
					<span class="gn-menu-toggle__bars" aria-hidden="true">
						<span></span>
						<span></span>
					</span>
				</button>
			</div>
		</div>
		<div class="gn-scroll-progress" aria-hidden="true"></div>
	</header>

	<nav id="gn-mobile-nav" class="gn-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile', 'grok-news' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'gn-nav__list',
				'fallback_cb'    => 'grok_news_fallback_primary_menu',
				'depth'          => 1,
			)
		);
		?>
		<div style="margin-top:1.5rem">
			<a class="gn-btn gn-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Try Grok', 'grok-news' ); ?>
			</a>
		</div>
	</nav>

	<main id="content" class="gn-main">
