(function () {
	'use strict';

	var STORAGE_KEY = 'grok-news-color-scheme';
	var header = document.querySelector('.gn-header');
	var menuToggle = document.querySelector('.gn-menu-toggle');
	var mobileNav = document.querySelector('.gn-mobile-nav');
	var themeToggle = document.querySelector('.gn-theme-toggle');

	function systemScheme() {
		return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
	}

	function storedScheme() {
		try {
			var value = localStorage.getItem(STORAGE_KEY);
			return value === 'light' || value === 'dark' ? value : null;
		} catch (e) {
			return null;
		}
	}

	function effectiveScheme() {
		return storedScheme() || systemScheme();
	}

	function applyScheme(scheme) {
		var root = document.documentElement;
		var isDark = scheme === 'dark';
		root.classList.toggle('dark', isDark);
		root.setAttribute('data-theme', scheme);
		root.style.colorScheme = scheme;
		if (themeToggle) {
			themeToggle.setAttribute(
				'aria-label',
				isDark ? themeToggle.getAttribute('data-label-light') : themeToggle.getAttribute('data-label-dark')
			);
			themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
		}
	}

	function syncFromPreference() {
		applyScheme(effectiveScheme());
	}

	function toggleScheme() {
		var next = effectiveScheme() === 'dark' ? 'light' : 'dark';
		try {
			localStorage.setItem(STORAGE_KEY, next);
		} catch (e) {
			/* ignore quota / private mode */
		}
		applyScheme(next);
	}

	syncFromPreference();

	if (themeToggle) {
		themeToggle.addEventListener('click', toggleScheme);
	}

	var media = window.matchMedia('(prefers-color-scheme: dark)');
	function onSystemChange() {
		if (!storedScheme()) {
			applyScheme(systemScheme());
		}
	}
	if (typeof media.addEventListener === 'function') {
		media.addEventListener('change', onSystemChange);
	} else if (typeof media.addListener === 'function') {
		media.addListener(onSystemChange);
	}

	var progressBar = document.querySelector('.gn-scroll-progress');

	function onScroll() {
		if (header) {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		}
		if (!progressBar) return;
		var scrolling = document.scrollingElement || document.documentElement;
		var max = scrolling.scrollHeight - window.innerHeight;
		var p = max > 0 ? Math.min(1, Math.max(0, scrolling.scrollTop / max)) : 0;
		progressBar.style.setProperty('--gn-scroll', p.toFixed(4));
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	window.addEventListener('load', onScroll);
	onScroll();

	if (menuToggle && mobileNav) {
		menuToggle.addEventListener('click', function () {
			var open = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			mobileNav.classList.toggle('is-open', !open);
			document.body.style.overflow = open ? '' : 'hidden';
		});
	}
})();
