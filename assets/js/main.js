/**
 * Fresh Consultant — Main JavaScript Entry
 * Mengelola sticky transparent header, mobile drawer, search modal, dan toast notifications.
 */

(function () {
	'use strict';

	/**
	 * Menampilkan toast notification sukses atau gagal.
	 *
	 * @param {string} message Pesan notifikasi.
	 * @param {'success'|'error'|'info'} type Tipe notifikasi.
	 */
	window.fcToast = function (message, type) {
		var container = document.getElementById('fc-toast-container');
		if (!container) {
			return;
		}

		var toast = document.createElement('div');
		toast.className = 'fc-toast is-' + (type || 'info');
		toast.setAttribute('role', 'status');

		var textSpan = document.createElement('span');
		textSpan.textContent = message;

		var closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.className = 'fc-toast-close';
		closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
		closeBtn.innerHTML = '&times;';

		toast.appendChild(textSpan);
		toast.appendChild(closeBtn);
		container.appendChild(toast);

		requestAnimationFrame(function () {
			toast.classList.add('is-visible');
		});

		function removeToast() {
			toast.classList.remove('is-visible');
			setTimeout(function () {
				if (toast.parentNode) {
					toast.parentNode.removeChild(toast);
				}
			}, 260);
		}

		closeBtn.addEventListener('click', removeToast);
		setTimeout(removeToast, 5000);
	};

	function initHeaderScroll() {
		var header = document.getElementById('fc-site-header');
		if (!header || header.getAttribute('data-transparent') !== '1') {
			return;
		}

		function updateHeaderState() {
			if (window.scrollY > 40) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		}

		updateHeaderState();
		window.addEventListener('scroll', updateHeaderState, { passive: true });
	}

	function initMobileDrawer() {
		var toggleBtn = document.getElementById('fc-mobile-toggle');
		var closeBtn = document.getElementById('fc-drawer-close');
		var drawer = document.getElementById('fc-mobile-drawer');
		var backdrop = document.getElementById('fc-drawer-backdrop');

		if (!toggleBtn || !drawer || !backdrop) {
			return;
		}

		function openDrawer() {
			backdrop.hidden = false;
			requestAnimationFrame(function () {
				backdrop.classList.add('is-visible');
				drawer.classList.add('is-open');
			});
			drawer.setAttribute('aria-hidden', 'false');
			toggleBtn.setAttribute('aria-expanded', 'true');
			document.body.classList.add('fc-drawer-open');
		}

		function closeDrawer() {
			drawer.classList.remove('is-open');
			backdrop.classList.remove('is-visible');
			drawer.setAttribute('aria-hidden', 'true');
			toggleBtn.setAttribute('aria-expanded', 'false');
			document.body.classList.remove('fc-drawer-open');
			setTimeout(function () {
				backdrop.hidden = true;
			}, 260);
		}

		toggleBtn.addEventListener('click', openDrawer);
		if (closeBtn) {
			closeBtn.addEventListener('click', closeDrawer);
		}
		backdrop.addEventListener('click', closeDrawer);

		// Submenu accordion di mobile drawer
		var subToggles = drawer.querySelectorAll('.fc-mobile-sub-toggle');
		subToggles.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var expanded = btn.getAttribute('aria-expanded') === 'true';
				var submenu = btn.nextElementSibling;
				btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
				if (submenu) {
					submenu.hidden = expanded;
				}
			});
		});

		// Tutup drawer saat klik anchor link di halaman yang sama
		drawer.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', closeDrawer);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
				closeDrawer();
			}
		});
	}

	function initSearchModal() {
		var trigger = document.getElementById('fc-search-trigger');
		var modal = document.getElementById('fc-search-modal');
		var closeBtn = document.getElementById('fc-search-close');
		var backdrop = document.getElementById('fc-search-modal-backdrop');
		var input = document.getElementById('fc-modal-search-input');

		if (!trigger || !modal) {
			return;
		}

		function openModal() {
			modal.hidden = false;
			trigger.setAttribute('aria-expanded', 'true');
			document.body.classList.add('fc-modal-open');
			if (input) {
				setTimeout(function () {
					input.focus();
				}, 50);
			}
		}

		function closeModal() {
			modal.hidden = true;
			trigger.setAttribute('aria-expanded', 'false');
			document.body.classList.remove('fc-modal-open');
		}

		trigger.addEventListener('click', openModal);
		if (closeBtn) {
			closeBtn.addEventListener('click', closeModal);
		}
		if (backdrop) {
			backdrop.addEventListener('click', closeModal);
		}

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !modal.hidden) {
				closeModal();
			}
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.documentElement.classList.add('fc-js-ready');
		initHeaderScroll();
		initMobileDrawer();
		initSearchModal();
	});
})();
