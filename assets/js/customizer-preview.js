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

	/* Hero background: color / image / video (file or YouTube) + scrim.
	   Elements are guarded; these bindings only run on the front page. */
	var heroSection   = document.querySelector('.hero');
	var heroBgColor   = document.querySelector('.hero__bg--color');
	var heroBgImage   = document.querySelector('.hero__bg--image');
	var heroBgVideo   = document.querySelector('.hero__bg--video');
	var heroScrim     = document.querySelector('.hero__scrim');

	function heroHexToRgba(hex, alpha) {
		hex = (hex || '').replace('#', '');
		if (hex.length === 3) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		var num = parseInt(hex, 16);
		if (isNaN(num)) {
			num = 0x1C1F1E;
		}
		var r = (num >> 16) & 255;
		var g = (num >> 8) & 255;
		var b = num & 255;
		return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
	}

	function heroSetMode(type) {
		if (!heroSection) {
			return;
		}
		['color', 'image', 'video'].forEach(function (t) {
			heroSection.classList.remove('hero--bg-color', 'hero--bg-image', 'hero--bg-video');
		});
		heroSection.classList.add('hero--bg-' + type);
	}

	wp.customize('hero_bg_type', function (setting) {
		setting.bind(heroSetMode);
	});

	wp.customize('hero_bg_color', function (setting) {
		setting.bind(function (to) {
			if (heroBgColor) {
				heroBgColor.style.backgroundColor = to;
			}
		});
	});

	/* Resolve a media control value (attachment ID or legacy URL) to a URL. */
	function heroMediaUrl(settingId, to) {
		if (typeof to === 'string' && to && /^(https?:)?\/\//i.test(to)) {
			return to;
		}
		var control = wp.customize.control(settingId);
		var attachment = control && control.params && control.params.attachment;
		if (attachment) {
			return typeof attachment.get === 'function'
				? (attachment.get('url') || '')
				: (attachment.url || (attachment.attributes && attachment.attributes.url) || '');
		}
		return '';
	}

	wp.customize('hero_bg_image', function (setting) {
		setting.bind(function (to) {
			if (!heroBgImage) {
				return;
			}
			var url = heroMediaUrl('hero_bg_image', to);
			if (url) {
				heroBgImage.style.backgroundImage = 'url("' + url + '")';
			}
		});
	});

	wp.customize('hero_video_source', function (setting) {
		setting.bind(function (to) {
			if (heroBgVideo) {
				heroBgVideo.dataset.videoSource = to;
			}
		});
	});

	function heroVideoMime(url) {
		return /\.webm(\?|$)/i.test(url || '') ? 'video/webm' : 'video/mp4';
	}

	wp.customize('hero_video_file', function (setting) {
		setting.bind(function (to) {
			if (!heroBgVideo) {
				return;
			}
			var video = heroBgVideo.querySelector('.hero__video');
			var url = to ? heroMediaUrl('hero_video_file', to) : '';
			if (url) {
				if (!video) {
					video = document.createElement('video');
					video.className = 'hero__video';
					video.autoplay = true;
					video.muted = true;
					video.loop = true;
					video.setAttribute('playsinline', '');
					video.setAttribute('preload', 'metadata');
					var source = document.createElement('source');
					video.appendChild(source);
					heroBgVideo.insertBefore(video, heroBgVideo.firstChild);
				}
				var source = video.querySelector('source');
				if (source) {
					source.src = url;
					source.type = heroVideoMime(url);
				}
				video.muted = true;
				if (typeof video.load === 'function') {
					video.load();
				}
				video.style.display = '';
			} else if (video) {
				video.style.display = 'none';
			}
		});
	});

	function heroYouTubeId(url) {
		url = (url || '').trim();
		var match = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:[^&#]*&)?v=|embed\/|shorts\/|live\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i);
		if (match) {
			return match[1];
		}
		if (/^[A-Za-z0-9_-]{11}$/.test(url)) {
			return url;
		}
		return '';
	}

	wp.customize('hero_youtube_url', function (setting) {
		setting.bind(function (to) {
			if (!heroBgVideo) {
				return;
			}
			var id = heroYouTubeId(to);
			var iframe = heroBgVideo.querySelector('.hero__youtube');
			if (id) {
				if (!iframe) {
					iframe = document.createElement('iframe');
					iframe.className = 'hero__youtube';
					iframe.title = 'Background video';
					iframe.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
					iframe.tabIndex = -1;
					heroBgVideo.appendChild(iframe);
				}
				iframe.src = 'https://www.youtube-nocookie.com/embed/' + id +
					'?autoplay=1&mute=1&loop=1&playlist=' + id +
					'&controls=0&modestbranding=1&rel=0&playsinline=1';
				iframe.style.display = '';
			} else if (iframe) {
				iframe.style.display = 'none';
			}
		});
	});

	function heroPaintScrim() {
		if (!heroScrim) {
			return;
		}
		var color = wp.customize('hero_overlay_color').get();
		var opacity = (parseInt(wp.customize('hero_overlay_opacity').get(), 10) || 0) / 100;
		heroScrim.style.backgroundColor = heroHexToRgba(color, opacity);
	}

	wp.customize('hero_overlay_enabled', function (setting) {
		setting.bind(function (to) {
			if (heroScrim) {
				heroScrim.hidden = !to;
			}
		});
	});
	wp.customize('hero_overlay_color', function (setting) {
		setting.bind(heroPaintScrim);
	});
	wp.customize('hero_overlay_opacity', function (setting) {
		setting.bind(heroPaintScrim);
	});

	/* Footer content (Customizer → Footer Content). */
	var footerAbout = document.querySelector('.footer-about');
	wp.customize('footer_col1_text', function (value) {
		value.bind(function (to) {
			if (footerAbout) {
				footerAbout.textContent = to;
			}
		});
	});

	var footerDisclaimer = document.querySelector('.footer-disclaimer');
	wp.customize('footer_disclaimer', function (value) {
		value.bind(function (to) {
			if (footerDisclaimer) {
				footerDisclaimer.textContent = to;
			}
		});
	});

	for (var i = 1; i <= 3; i++) {
		(function (n) {
			wp.customize('footer_link' + n + '_label', function (value) {
				value.bind(function (to) {
					var link = document.querySelectorAll('.footer-menu a')[n - 1];
					if (link) {
						link.textContent = to;
					}
				});
			});
		})(i);
	}

	/* Private Showings band (Customizer → Private Showings Band). */
	var showingMap = {
		showing_eyebrow: '.showing-band__eyebrow',
		showing_title: '.showing-band__title',
		showing_text: '.showing-band__text',
		showing_agent_name: '.showing-band__agent-name',
		showing_agent_role: '.showing-band__agent-role',
		showing_phone_label: '.showing-band__phone',
		showing_button_text: '.showing-band__button',
		showing_footnote: '.showing-band__footnote'
	};

	Object.keys(showingMap).forEach(function (key) {
		wp.customize(key, function (value) {
			value.bind(function (to) {
				var el = document.querySelector(showingMap[key]);
				if (el) {
					el.textContent = to;
				}
			});
		});
	});
})();
