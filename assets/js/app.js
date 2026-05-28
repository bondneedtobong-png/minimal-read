/**
 * MinimalRead front-end script.
 *
 * - Theme switcher (light/dark) with localStorage persistence.
 * - Mobile menu toggle.
 * - Native lazy-loading is set on images via PHP `loading="lazy"`; here we add
 *   a small fallback that triggers IntersectionObserver-based loading for
 *   images that opt in via `data-src`.
 */

(function () {
	'use strict';

	// ---- Theme toggle ----
	const STORAGE_KEY = 'minimal-read-theme';

	function applyTheme(theme) {
		document.documentElement.setAttribute('data-theme', theme);
		try { localStorage.setItem(STORAGE_KEY, theme); } catch (e) {}
	}

	function currentTheme() {
		const attr = document.documentElement.getAttribute('data-theme');
		return attr === 'dark' ? 'dark' : 'light';
	}

	function initThemeToggle() {
		const toggle = document.querySelector('.theme-toggle');
		if (!toggle) return;
		toggle.addEventListener('click', function () {
			applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
		});

		// React to system preference changes if user has not chosen yet
		if (window.matchMedia) {
			try {
				const saved = localStorage.getItem(STORAGE_KEY);
				if (!saved) {
					const mq = window.matchMedia('(prefers-color-scheme: dark)');
					mq.addEventListener && mq.addEventListener('change', function (e) {
						if (!localStorage.getItem(STORAGE_KEY)) {
							document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
						}
					});
				}
			} catch (e) {}
		}
	}

	// ---- Mobile menu toggle ----
	function initNavToggle() {
		const nav = document.querySelector('.site-nav');
		const btn = document.querySelector('.nav-toggle');
		if (!nav || !btn) return;

		btn.addEventListener('click', function () {
			const open = nav.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		// Close menu on outside click
		document.addEventListener('click', function (e) {
			if (!nav.contains(e.target) && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
			}
		});

		// Close menu on escape
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
				btn.focus();
			}
		});
	}

	// ---- Lazy load fallback ----
	function initLazyLoad() {
		const images = document.querySelectorAll('img[data-src]');
		if (!images.length) return;

		if (!('IntersectionObserver' in window)) {
			images.forEach(function (img) { img.src = img.getAttribute('data-src'); });
			return;
		}

		const observer = new IntersectionObserver(function (entries, obs) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					const img = entry.target;
					const src = img.getAttribute('data-src');
					if (src) {
						img.src = src;
						img.removeAttribute('data-src');
					}
					obs.unobserve(img);
				}
			});
		}, { rootMargin: '200px 0px' });

		images.forEach(function (img) { observer.observe(img); });
	}

	// ---- Reading progress bar (small UX touch) ----
	function initReadingProgress() {
		const article = document.querySelector('.single-post__content');
		if (!article) return;

		const bar = document.createElement('div');
		bar.className = 'reading-progress';
		bar.style.cssText = 'position:fixed;top:0;left:0;height:3px;width:0;background:var(--accent);z-index:60;transition:width 80ms linear;';
		document.body.appendChild(bar);

		function update() {
			const rect = article.getBoundingClientRect();
			const total = rect.height - window.innerHeight;
			const scrolled = -rect.top;
			const pct = Math.max(0, Math.min(100, (scrolled / total) * 100));
			bar.style.width = pct + '%';
		}
		window.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	}

	function init() {
		initThemeToggle();
		initNavToggle();
		initLazyLoad();
		initReadingProgress();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
