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

	function initCatalogFilterAndPagination() {
		var form = document.getElementById('fc-catalog-filter-form');
		if (!form || typeof fcThemeConfig === 'undefined') {
			return;
		}

		var searchInput = document.getElementById('fc-filter-search');
		var kategoriSelect = document.getElementById('fc-filter-kategori');
		var metodeSelect = document.getElementById('fc-filter-metode');
		var sertifikasiSelect = document.getElementById('fc-filter-sertifikasi');
		var lokasiSelect = document.getElementById('fc-filter-lokasi');
		var sortSelect = document.getElementById('fc-filter-sort');
		var resetBtn = document.getElementById('fc-reset-filters');

		var secSert = document.getElementById('section-sertifikasi');
		var secNon = document.getElementById('section-non-sertifikasi');
		var gridSert = document.getElementById('fc-grid-sertifikasi');
		var gridNon = document.getElementById('fc-grid-non-sertifikasi');
		var pagSert = document.getElementById('fc-pagination-sertifikasi');
		var pagNon = document.getElementById('fc-pagination-non-sertifikasi');
		var countSert = document.getElementById('fc-count-sertifikasi');
		var countNon = document.getElementById('fc-count-non-sertifikasi');

		var initialParams = new URLSearchParams(window.location.search);
		var currentPagedSert = Math.max(1, parseInt(initialParams.get('paged_sert') || '1', 10) || 1);
		var currentPagedNon = Math.max(1, parseInt(initialParams.get('paged_non') || '1', 10) || 1);
		var searchTimer = null;

		function toggleResetButton() {
			if (!resetBtn) {
				return;
			}
			var hasFilter =
				(searchInput && searchInput.value.trim() !== '') ||
				(kategoriSelect && kategoriSelect.value !== '') ||
				(metodeSelect && metodeSelect.value !== '') ||
				(sertifikasiSelect && sertifikasiSelect.value !== '') ||
				(lokasiSelect && lokasiSelect.value !== '') ||
				(sortSelect && sortSelect.value !== 'terbaru');
			resetBtn.hidden = !hasFilter;
		}

		function syncUrlState() {
			if (!window.history || !window.history.replaceState) {
				return;
			}
			var params = new URLSearchParams();
			if (searchInput && searchInput.value.trim()) params.set('q', searchInput.value.trim());
			if (kategoriSelect && kategoriSelect.value) params.set('kategori', kategoriSelect.value);
			if (metodeSelect && metodeSelect.value) params.set('metode', metodeSelect.value);
			if (sertifikasiSelect && sertifikasiSelect.value) params.set('sertifikasi', sertifikasiSelect.value);
			if (lokasiSelect && lokasiSelect.value) params.set('lokasi', lokasiSelect.value);
			if (sortSelect && sortSelect.value && sortSelect.value !== 'terbaru') params.set('sort', sortSelect.value);
			if (currentPagedSert > 1) params.set('paged_sert', String(currentPagedSert));
			if (currentPagedNon > 1) params.set('paged_non', String(currentPagedNon));

			var qs = params.toString();
			var nextUrl = window.location.pathname + (qs ? '?' + qs : '');
			window.history.replaceState(null, '', nextUrl);
		}

		function fetchCatalog(targetSection) {
			toggleResetButton();
			syncUrlState();

			if ((targetSection === 'all' || targetSection === 'sertifikasi') && gridSert) {
				gridSert.classList.add('is-loading');
			}
			if ((targetSection === 'all' || targetSection === 'non-sertifikasi') && gridNon) {
				gridNon.classList.add('is-loading');
			}

			var body = new FormData();
			body.append('action', 'fc_filter_pelatihan');
			body.append('nonce', fcThemeConfig.nonce || '');
			body.append('section', targetSection);
			body.append('search', searchInput ? searchInput.value.trim() : '');
			body.append('kategori', kategoriSelect ? kategoriSelect.value : '');
			body.append('metode', metodeSelect ? metodeSelect.value : '');
			body.append('sertifikasi', sertifikasiSelect ? sertifikasiSelect.value : '');
			body.append('lokasi', lokasiSelect ? lokasiSelect.value : '');
			body.append('sort', sortSelect ? sortSelect.value : 'terbaru');
			body.append('paged_sert', String(currentPagedSert));
			body.append('paged_non', String(currentPagedNon));

			fetch(fcThemeConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					if (!json || !json.success || !json.data) {
						throw new Error('Gagal memuat data pelatihan.');
					}

					var data = json.data;
					if (secSert && secNon) {
						secSert.hidden = data.sertifikasi_filter === 'non-sertifikasi';
						secNon.hidden = data.sertifikasi_filter === 'sertifikasi';
					}

					if (data.sertifikasi && gridSert && pagSert) {
						gridSert.innerHTML = data.sertifikasi.grid_html;
						pagSert.innerHTML = data.sertifikasi.pagination_html;
						if (countSert) {
							countSert.textContent = data.sertifikasi.found + ' program';
						}
					}

					if (data.non_sertifikasi && gridNon && pagNon) {
						gridNon.innerHTML = data.non_sertifikasi.grid_html;
						pagNon.innerHTML = data.non_sertifikasi.pagination_html;
						if (countNon) {
							countNon.textContent = data.non_sertifikasi.found + ' program';
						}
					}
				})
				.catch(function () {
					window.fcToast('Terjadi kendala saat memuat katalog pelatihan.', 'error');
				})
				.finally(function () {
					if (gridSert) gridSert.classList.remove('is-loading');
					if (gridNon) gridNon.classList.remove('is-loading');
				});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			currentPagedSert = 1;
			currentPagedNon = 1;
			fetchCatalog('all');
		});

		[kategoriSelect, metodeSelect, sertifikasiSelect, lokasiSelect, sortSelect].forEach(function (sel) {
			if (!sel) return;
			sel.addEventListener('change', function () {
				currentPagedSert = 1;
				currentPagedNon = 1;
				fetchCatalog('all');
			});
		});

		if (searchInput) {
			searchInput.addEventListener('input', function () {
				clearTimeout(searchTimer);
				searchTimer = setTimeout(function () {
					currentPagedSert = 1;
					currentPagedNon = 1;
					fetchCatalog('all');
				}, 380);
			});
		}

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				if (searchInput) searchInput.value = '';
				if (kategoriSelect) kategoriSelect.value = '';
				if (metodeSelect) metodeSelect.value = '';
				if (sertifikasiSelect) sertifikasiSelect.value = '';
				if (lokasiSelect) lokasiSelect.value = '';
				if (sortSelect) sortSelect.value = 'terbaru';
				currentPagedSert = 1;
				currentPagedNon = 1;
				fetchCatalog('all');
			});
		}

		// Dual independent pagination click delegation
		document.addEventListener('click', function (e) {
			var pageBtn = e.target.closest('.fc-pagination .fc-page-btn');
			if (!pageBtn || pageBtn.classList.contains('is-disabled')) {
				return;
			}
			var nav = pageBtn.closest('.fc-pagination');
			if (!nav) return;

			e.preventDefault();
			var section = nav.getAttribute('data-section');
			var targetPage = parseInt(pageBtn.getAttribute('data-page') || '1', 10);
			if (isNaN(targetPage) || targetPage < 1) return;

			if (section === 'sertifikasi') {
				currentPagedSert = targetPage;
				fetchCatalog('sertifikasi');
				if (secSert) secSert.scrollIntoView({ behavior: 'smooth', block: 'start' });
			} else if (section === 'non-sertifikasi') {
				currentPagedNon = targetPage;
				fetchCatalog('non-sertifikasi');
				if (secNon) secNon.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.documentElement.classList.add('fc-js-ready');
		initHeaderScroll();
		initMobileDrawer();
		initSearchModal();
		initCatalogFilterAndPagination();
	});
})();
