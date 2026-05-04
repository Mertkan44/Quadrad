(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// --- Sticky Header ---
		var header = document.getElementById('masthead');
		var scrollThreshold = 50;
		var ticking = false;

		function updateHeader() {
			if (window.scrollY > scrollThreshold) {
				header.classList.add('scrolled');
			} else {
				header.classList.remove('scrolled');
			}
			ticking = false;
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				requestAnimationFrame(updateHeader);
				ticking = true;
			}
		});

		// --- Mobile Menu ---
		var menuToggle = document.querySelector('.mobile-menu-toggle');
		var menuOverlay = document.getElementById('mobile-menu-overlay');
		var menuClose = document.querySelector('.mobile-menu-close');
		var body = document.body;

		// Create backdrop
		var backdrop = document.createElement('div');
		backdrop.className = 'mobile-menu-backdrop';
		body.appendChild(backdrop);

		function openMenu() {
			body.classList.add('menu-open');
			menuOverlay.classList.add('active');
			menuOverlay.setAttribute('aria-hidden', 'false');
			menuToggle.setAttribute('aria-expanded', 'true');
		}

		function closeMenu() {
			body.classList.remove('menu-open');
			menuOverlay.classList.remove('active');
			menuOverlay.setAttribute('aria-hidden', 'true');
			menuToggle.setAttribute('aria-expanded', 'false');
		}

		if (menuToggle) {
			menuToggle.addEventListener('click', function () {
				if (body.classList.contains('menu-open')) {
					closeMenu();
				} else {
					openMenu();
				}
			});
		}

		if (menuClose) {
			menuClose.addEventListener('click', closeMenu);
		}

		backdrop.addEventListener('click', closeMenu);

		// Close on Escape
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && body.classList.contains('menu-open')) {
				closeMenu();
			}
		});

		// Close on mobile nav link click
		var mobileLinks = document.querySelectorAll('.mobile-nav-menu a');
		mobileLinks.forEach(function (link) {
			link.addEventListener('click', closeMenu);
		});

		// --- Search Toggle ---
		var searchToggle = document.querySelector('.search-toggle');
		var searchOverlay = document.querySelector('.search-overlay');

		if (searchToggle && searchOverlay) {
			searchToggle.addEventListener('click', function () {
				searchOverlay.classList.toggle('active');
				var isActive = searchOverlay.classList.contains('active');
				searchOverlay.setAttribute('aria-hidden', String(!isActive));
				if (isActive) {
					var input = searchOverlay.querySelector('.search-field');
					if (input) input.focus();
				}
			});
		}

		// --- Smooth Scroll ---
		document.addEventListener('click', function (e) {
			var link = e.target.closest('a[href^="#"]');
			if (!link) return;

			var targetId = link.getAttribute('href');
			if (targetId === '#') return;

			var target = document.querySelector(targetId);
			if (!target) return;

			e.preventDefault();
			var headerHeight = header ? header.offsetHeight : 0;
			var targetPos = target.getBoundingClientRect().top + window.scrollY - headerHeight;

			window.scrollTo({
				top: targetPos,
				behavior: 'smooth'
			});
		});

		// --- Category Pill Active State ---
		var pills = document.querySelectorAll('.category-pill');
		pills.forEach(function (pill) {
			pill.addEventListener('click', function (e) {
				e.preventDefault();
				pills.forEach(function (p) { p.classList.remove('active'); });
				pill.classList.add('active');
			});
		});

		// --- Scroll Reveal (Intersection Observer) ---
		var animElements = document.querySelectorAll('[data-animate]');
		if (animElements.length && 'IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			}, {
				threshold: 0.15,
				rootMargin: '0px 0px -40px 0px'
			});

			animElements.forEach(function (el) {
				observer.observe(el);
			});
		}
	});
})();
