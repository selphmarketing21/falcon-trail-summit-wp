/**
 * Customizer live preview (postMessage) for the header CTA and hero fields.
 * Settings that change markup/URLs (enable, link type, page, custom URL) use
 * transport 'refresh' in PHP and reload the preview automatically.
 */
(function () {
	'use strict';

	if (!window.wp || !wp.customize) {
		return;
	}

	var root = document.documentElement;
	var cta = document.querySelector('.cta-button');

	/* CTA label */
	wp.customize('cta_text', function (value) {
		value.bind(function (to) {
			if (cta) {
				cta.textContent = to;
			}
		});
	});

	/* CTA colors */
	wp.customize('cta_bg_color', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-bg', to);
		});
	});
	wp.customize('cta_text_color', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-color', to);
		});
	});
	wp.customize('cta_border_color', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-border-color', to);
		});
	});

	/* CTA typography */
	wp.customize('cta_font_size', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-font-size', parseInt(to, 10) + 'px');
		});
	});
	wp.customize('cta_font_weight', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-font-weight', parseInt(to, 10));
		});
	});

	/* CTA border geometry */
	wp.customize('cta_border_width', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-border-width', parseInt(to, 10) + 'px');
		});
	});
	wp.customize('cta_border_radius', function (value) {
		value.bind(function (to) {
			root.style.setProperty('--cta-border-radius', parseInt(to, 10) + 'px');
		});
	});

	/* Hero fields (front page only; elements are guarded). */
	var eyebrow = document.querySelector('.hero__eyebrow');
	wp.customize('hero_eyebrow', function (value) {
		value.bind(function (to) {
			if (!eyebrow) {
				return;
			}
			eyebrow.textContent = to;
			eyebrow.style.display = to ? '' : 'none';
		});
	});

	var title = document.querySelector('.hero__title');
	wp.customize('hero_title', function (value) {
		value.bind(function (to) {
			if (title) {
				title.textContent = to;
			}
		});
	});

	var caption = document.querySelector('.hero__media-note');
	wp.customize('hero_caption', function (value) {
		value.bind(function (to) {
			if (!caption) {
				return;
			}
			caption.textContent = to;
			caption.style.display = to ? '' : 'none';
		});
	});
})();
