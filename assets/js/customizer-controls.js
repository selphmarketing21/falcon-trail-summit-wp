/**
 * Customizer pane (left sidebar) live visibility for the Front Page Hero
 * controls. PHP active_callback closures are evaluated server-side on initial
 * load only, so this script mirrors them while settings change; the preview
 * iframe itself is handled by customizer-preview.js.
 */
(function () {
	'use strict';

	if (!window.wp || !wp.customize) {
		return;
	}

	function setVisible(id, visible) {
		var el = document.getElementById('customize-control-' + id);
		if (el) {
			/* Inline style overrides core's .customize-control-hidden display rule. */
			el.style.display = visible ? 'block' : 'none';
		}
	}

	wp.customize.bind('ready', function () {
		var type = wp.customize('hero_bg_type');
		var source = wp.customize('hero_video_source');
		var overlay = wp.customize('hero_overlay_enabled');

		function refresh() {
			var t = type ? type.get() : 'color';
			var s = source ? source.get() : 'file';
			var o = overlay ? !!overlay.get() : true;

			setVisible('hero_bg_color', t === 'color');
			setVisible('hero_bg_image', t === 'image');
			setVisible('hero_video_source', t === 'video');
			setVisible('hero_video_poster', t === 'video');
			setVisible('hero_video_file', t === 'video' && s === 'file');
			setVisible('hero_youtube_url', t === 'video' && s === 'youtube');
			setVisible('hero_overlay_color', o);
			setVisible('hero_overlay_opacity', o);
		}

		if (type) {
			type.bind(refresh);
		}
		if (source) {
			source.bind(refresh);
		}
		if (overlay) {
			overlay.bind(refresh);
		}
		refresh();
	});
})();
