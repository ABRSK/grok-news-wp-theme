(function () {
	'use strict';

	var header = document.querySelector('.gn-header');
	var toggle = document.querySelector('.gn-menu-toggle');
	var mobileNav = document.querySelector('.gn-mobile-nav');

	function onScroll() {
		if (!header) return;
		header.classList.toggle('is-scrolled', window.scrollY > 8);
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	if (toggle && mobileNav) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			mobileNav.classList.toggle('is-open', !open);
			document.body.style.overflow = open ? '' : 'hidden';
		});
	}
})();
