<?php
/**
 * Footer template.
 *
 * @package Grok_News
 */
?>
	</main>

	<section class="gn-follow" aria-labelledby="gn-follow-title">
		<div class="gn-container">
			<h2 id="gn-follow-title" class="gn-follow__title"><?php esc_html_e( 'Follow along.', 'grok-news' ); ?></h2>
			<p class="gn-follow__text">
				<?php esc_html_e( 'Every change to Grok, as it ships — here, in the release notes, and on X.', 'grok-news' ); ?>
			</p>
			<div class="gn-follow__actions">
				<a class="gn-btn gn-btn--primary" href="https://x.com/grok" rel="noopener noreferrer" target="_blank">
					<?php esc_html_e( 'Follow @grok', 'grok-news' ); ?>
				</a>
				<a class="gn-btn gn-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Release notes', 'grok-news' ); ?>
				</a>
			</div>
		</div>
	</section>

	<footer class="gn-footer" role="contentinfo">
		<div class="gn-container">
			<div class="gn-footer__grid">
				<div class="gn-footer__brand">
					<a class="gn-footer__brand-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<svg width="34" height="32" viewBox="0 0 34 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M13.374 20.5407L24.4555 12.3506C24.9988 11.9491 25.7753 12.1057 26.0342 12.7294C27.3966 16.0185 26.7879 19.9712 24.0772 22.6851C21.3666 25.3989 17.595 25.9941 14.1477 24.6386L10.3818 26.3843C15.7832 30.0806 22.3422 29.1665 26.4409 25.0601C29.692 21.8051 30.6989 17.3683 29.7574 13.3673L29.7659 13.3758C28.4006 7.49809 30.1016 5.14871 33.5859 0.344576C33.6683 0.230667 33.7508 0.116757 33.8333 0L29.2482 4.59055V4.57631L13.3712 20.5436" fill="currentColor"></path>
							<path d="M11.0867 22.5312C7.20979 18.8234 7.87821 13.0852 11.1862 9.77618C13.6323 7.3271 17.64 6.32755 21.1385 7.79698L24.8959 6.05986C24.219 5.57005 23.3514 5.04322 22.3559 4.67301C17.8562 2.81914 12.469 3.7418 8.81115 7.40114C5.29271 10.9238 4.18626 16.3402 6.08628 20.9621C7.5056 24.4164 5.17893 26.8597 2.8352 29.3259C2.00465 30.2001 1.17126 31.0744 0.5 31.9999L11.0838 22.534" fill="currentColor"></path>
						</svg>
					</a>
					<p class="gn-footer__tag"><?php bloginfo( 'description' ); ?></p>
				</div>

				<div class="gn-footer__col">
					<h3><?php esc_html_e( 'Product', 'grok-news' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Grok', 'grok-news' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Grok Bot', 'grok-news' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Grok Build', 'grok-news' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Grok Voice', 'grok-news' ); ?></a></li>
					</ul>
				</div>

				<div class="gn-footer__col">
					<h3><?php esc_html_e( 'Resources', 'grok-news' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'News', 'grok-news' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Release notes', 'grok-news' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_search_link() ); ?>"><?php esc_html_e( 'Search', 'grok-news' ); ?></a></li>
						<?php
						if ( has_nav_menu( 'footer' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer',
									'container'      => false,
									'items_wrap'     => '%3$s',
									'depth'          => 1,
								)
							);
						}
						?>
					</ul>
				</div>

				<div class="gn-footer__col">
					<h3><?php esc_html_e( 'Company', 'grok-news' ); ?></h3>
					<ul>
						<li><a href="https://x.com/grok" rel="noopener noreferrer" target="_blank">@grok</a></li>
						<li><a href="https://x.com/spacexsi" rel="noopener noreferrer" target="_blank">@SpaceXSI</a></li>
					</ul>
				</div>
			</div>

			<div class="gn-footer__bottom">
				<span>
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
					<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				</span>
				<span>
					<a class="gn-footer__credit" href="https://github.com/ABRSK/grok-news-wp-theme" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Inspired by Grok News', 'grok-news' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'grok-news' ); ?></span>
					</a>
				</span>
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
