/**
 * Mobile navigation: hamburger toggle, ARIA state, Escape-to-close,
 * and auto-close when a link is chosen or the viewport widens.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('site-navigation');

	if (!toggle || !nav) {
		return;
	}

	var mobileQuery = window.matchMedia('(max-width: 959px)');

	function setOpen(open) {
		nav.classList.toggle('is-open', open);
		toggle.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
	}

	toggle.addEventListener('click', function () {
		setOpen(!nav.classList.contains('is-open'));
	});

	/* Close on Escape and return focus to the button. */
	document.addEventListener('keydown', function (event) {
		if ('Escape' === event.key && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	/* Choose a link on mobile → close the panel. */
	nav.querySelectorAll('a').forEach(function (link) {
		link.addEventListener('click', function () {
			if (mobileQuery.matches) {
				setOpen(false);
			}
		});
	});

	/* Reset state when switching back to the desktop layout. */
	mobileQuery.addEventListener('change', function (event) {
		if (!event.matches && nav.classList.contains('is-open')) {
			setOpen(false);
		}
	});
})();

/* Hero background videos: force muted so browsers allow autoplay, and pause
   them when the visitor prefers reduced motion. */
(function () {
	'use strict';
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	function applyMotion() {
		document.querySelectorAll('video.hero__video').forEach(function (video) {
			video.muted = true;
			video.setAttribute('muted', 'muted');
			if (reduceMotion.matches) {
				video.pause();
			} else {
				var play = video.play();
				if (play && typeof play.catch === 'function') {
					play.catch(function () {});
				}
			}
		});
	}

	applyMotion();
	if (typeof reduceMotion.addEventListener === 'function') {
		reduceMotion.addEventListener('change', applyMotion);
	}
})();
