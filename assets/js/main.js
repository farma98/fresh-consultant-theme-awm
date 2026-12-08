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
					if (typeof window.fcObserveCards === 'function') {
						window.fcObserveCards();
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

		// Pastikan link navbar ke #section-sertifikasi / #section-non-sertifikasi membuka section jika sedang tersembunyi oleh filter
		document.querySelectorAll('a[href*="#section-sertifikasi"], a[href*="#section-non-sertifikasi"]').forEach(function (anchor) {
			anchor.addEventListener('click', function () {
				var href = anchor.getAttribute('href') || '';
				var targetId = href.indexOf('#section-non-sertifikasi') !== -1 ? 'section-non-sertifikasi' : 'section-sertifikasi';
				var targetEl = document.getElementById(targetId);
				if (targetEl && targetEl.hidden && sertifikasiSelect) {
					sertifikasiSelect.value = '';
					currentPagedSert = 1;
					currentPagedNon = 1;
					targetEl.hidden = false;
					fetchCatalog('all');
				}
			});
		});
	}

	/**
	 * Helper validasi field tunggal secara real-time.
	 *
	 * @param {HTMLInputElement|HTMLSelectElement|HTMLTextAreaElement} input
	 * @returns {string} Pesan error (kosong jika valid).
	 */
	window.fcValidateInput = function (input) {
		var name = input.getAttribute('name') || '';
		var value = (input.value || '').trim();
		var isRequired = input.hasAttribute('required');

		if (isRequired && value === '') {
			return 'Bidang ini wajib diisi.';
		}

		if (value !== '' && input.type === 'email') {
			var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!emailRegex.test(value)) {
				return 'Masukkan format email yang valid.';
			}
		}

		if (value !== '' && (name === 'hp' || input.type === 'tel')) {
			var digits = value.replace(/\D/g, '');
			if (digits.length < 9) {
				return 'Nomor HP / WhatsApp minimal 9 digit angka.';
			}
		}

		return '';
	};

	window.fcSetFieldError = function (form, fieldName, message) {
		var input = form.querySelector('[name="' + fieldName + '"]');
		var errorEl = form.querySelector('[data-error-for="' + fieldName + '"]');
		var group = input ? input.closest('.fc-form-group') : null;

		if (group) {
			if (message) {
				group.classList.add('has-error');
			} else {
				group.classList.remove('has-error');
			}
		}
		if (errorEl) {
			errorEl.textContent = message || '';
		}
	};

	function initDetailPageInteractions() {
		// Accordion Modul yang Dipelajari
		var triggers = document.querySelectorAll('.fc-accordion-trigger');
		triggers.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var item = btn.closest('.fc-accordion-item');
				if (!item) return;
				var isOpen = item.classList.toggle('is-open');
				btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		});

		// Sticky anchor tabs scroll-spy
		var tabLinks = document.querySelectorAll('.fc-detail-tabs .fc-tab-link');
		if (tabLinks.length > 0) {
			var sections = [];
			tabLinks.forEach(function (link) {
				var targetId = link.getAttribute('href');
				if (targetId && targetId.charAt(0) === '#') {
					var sec = document.querySelector(targetId);
					if (sec) sections.push({ link: link, sec: sec });
				}
			});

			tabLinks.forEach(function (link) {
				link.addEventListener('click', function () {
					tabLinks.forEach(function (l) { l.classList.remove('is-active'); });
					link.classList.add('is-active');
				});
			});

			window.addEventListener('scroll', function () {
				var offset = window.scrollY + 180;
				var current = sections[0];
				sections.forEach(function (item) {
					if (item.sec.offsetTop <= offset) {
						current = item;
					}
				});
				if (current) {
					tabLinks.forEach(function (l) { l.classList.remove('is-active'); });
					current.link.classList.add('is-active');
				}
			}, { passive: true });
		}

		// Quick Registration Form real-time validation & AJAX submit
		var quickForm = document.getElementById('fc-quick-reg-form');
		if (quickForm && typeof fcThemeConfig !== 'undefined') {
			var inputs = quickForm.querySelectorAll('input, textarea, select');
			inputs.forEach(function (el) {
				el.addEventListener('blur', function () {
					var msg = window.fcValidateInput(el);
					window.fcSetFieldError(quickForm, el.getAttribute('name'), msg);
				});
				el.addEventListener('input', function () {
					var group = el.closest('.fc-form-group');
					if (group && group.classList.contains('has-error')) {
						var msg = window.fcValidateInput(el);
						window.fcSetFieldError(quickForm, el.getAttribute('name'), msg);
					}
				});
			});

			quickForm.addEventListener('submit', function (e) {
				e.preventDefault();
				var hasError = false;
				var alertBox = document.getElementById('fc-quick-form-alert');
				var submitBtn = document.getElementById('fc-quick-submit-btn');

				inputs.forEach(function (el) {
					if (el.type === 'hidden') return;
					var msg = window.fcValidateInput(el);
					window.fcSetFieldError(quickForm, el.getAttribute('name'), msg);
					if (msg) hasError = true;
				});

				if (hasError) {
					window.fcToast('Mohon lengkapi seluruh bidang yang wajib diisi.', 'error');
					return;
				}

				if (submitBtn) {
					submitBtn.disabled = true;
					submitBtn.querySelector('.fc-btn-label').textContent = 'Mengirim...';
				}
				if (alertBox) {
					alertBox.hidden = true;
				}

				var body = new FormData(quickForm);
				body.append('action', 'fc_submit_pendaftaran');
				body.append('nonce', fcThemeConfig.nonce || '');

				fetch(fcThemeConfig.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: body
				})
					.then(function (res) { return res.json(); })
					.then(function (json) {
						if (!json || !json.success) {
							if (json && json.data && json.data.errors) {
								Object.keys(json.data.errors).forEach(function (field) {
									window.fcSetFieldError(quickForm, field, json.data.errors[field]);
								});
							}
							var errMsg = (json && json.data && json.data.message) ? json.data.message : 'Gagal mengirim pendaftaran.';
							if (alertBox) {
								alertBox.className = 'fc-form-alert is-error';
								alertBox.textContent = errMsg;
								alertBox.hidden = false;
							}
							window.fcToast(errMsg, 'error');
							return;
						}

						var okMsg = json.data.message || 'Pendaftaran berhasil dikirim!';
						if (alertBox) {
							alertBox.className = 'fc-form-alert is-success';
							alertBox.textContent = okMsg;
							alertBox.hidden = false;
						}
						window.fcToast(okMsg, 'success');

						var savedTitle = quickForm.querySelector('[name="judul_pelatihan"]') ? quickForm.querySelector('[name="judul_pelatihan"]').value : '';
						quickForm.reset();
						if (quickForm.querySelector('[name="judul_pelatihan"]')) {
							quickForm.querySelector('[name="judul_pelatihan"]').value = savedTitle;
						}
					})
					.catch(function () {
						window.fcToast('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
					})
					.finally(function () {
						if (submitBtn) {
							submitBtn.disabled = false;
							submitBtn.querySelector('.fc-btn-label').textContent = 'Daftar Pelatihan Sekarang';
						}
					});
			});
		}
	}

	function initMultiStepForm() {
		var form = document.getElementById('fc-multistep-form');
		if (!form || typeof fcThemeConfig === 'undefined') {
			return;
		}

		var wrapper = document.getElementById('fc-multistep-wrapper');
		var successPane = document.getElementById('fc-ms-success');
		var stepCounter = document.getElementById('fc-step-counter');
		var stepSubtitle = document.getElementById('fc-step-subtitle');
		var segments = document.querySelectorAll('#fc-progress-segments .fc-progress-seg');
		var panes = form.querySelectorAll('.fc-step-pane');
		var alertBox = document.getElementById('fc-ms-form-alert');
		var submitBtn = document.getElementById('fc-ms-submit-btn');
		var resetBtn = document.getElementById('fc-ms-reset-btn');

		var stepTitles = {
			1: 'Kebutuhan Pelatihan',
			2: 'Data Kontak PIC',
			3: 'Jadwal & Konfirmasi'
		};

		var currentStep = 1;

		function updateSummary() {
			var judulVal = (form.querySelector('[name="judul_pelatihan"]') || {}).value || '-';
			var persVal = (form.querySelector('[name="perusahaan"]') || {}).value || '-';
			var namaVal = (form.querySelector('[name="nama"]') || {}).value || '';
			var hpVal = (form.querySelector('[name="hp"]') || {}).value || '';

			var elJudul = form.querySelector('[data-summary="judul_pelatihan"]');
			var elPers = form.querySelector('[data-summary="perusahaan"]');
			var elPic = form.querySelector('[data-summary="pic"]');

			if (elJudul) elJudul.textContent = judulVal || '-';
			if (elPers) elPers.textContent = persVal || '-';
			if (elPic) elPic.textContent = (namaVal ? namaVal : '-') + (hpVal ? ' (' + hpVal + ')' : '');
		}

		function goToStep(stepNumber) {
			currentStep = stepNumber;
			panes.forEach(function (pane) {
				var paneStep = parseInt(pane.getAttribute('data-step'), 10);
				if (paneStep === stepNumber) {
					pane.hidden = false;
					pane.classList.add('is-active');
				} else {
					pane.hidden = true;
					pane.classList.remove('is-active');
				}
			});

			segments.forEach(function (seg) {
				var segNum = parseInt(seg.getAttribute('data-step-seg'), 10);
				seg.classList.toggle('is-done', segNum < stepNumber);
				seg.classList.toggle('is-active', segNum <= stepNumber);
			});

			if (stepCounter) {
				stepCounter.textContent = 'Langkah ' + stepNumber + ' dari 3';
			}
			if (stepSubtitle) {
				stepSubtitle.textContent = stepTitles[stepNumber] || '';
			}
			if (stepNumber === 3) {
				updateSummary();
			}
		}

		function validateStep(stepNumber) {
			var pane = form.querySelector('.fc-step-pane[data-step="' + stepNumber + '"]');
			if (!pane) return true;
			var fields = pane.querySelectorAll('input, select, textarea');
			var valid = true;

			fields.forEach(function (field) {
				var msg = window.fcValidateInput(field);
				window.fcSetFieldError(form, field.getAttribute('name'), msg);
				if (msg) valid = false;
			});

			return valid;
		}

		// Real-time blur & input validation
		form.querySelectorAll('input, select, textarea').forEach(function (el) {
			el.addEventListener('blur', function () {
				var msg = window.fcValidateInput(el);
				window.fcSetFieldError(form, el.getAttribute('name'), msg);
			});
			el.addEventListener('input', function () {
				var group = el.closest('.fc-form-group');
				if (group && group.classList.contains('has-error')) {
					var msg = window.fcValidateInput(el);
					window.fcSetFieldError(form, el.getAttribute('name'), msg);
				}
			});
		});

		form.querySelectorAll('.fc-next-step').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (!validateStep(currentStep)) {
					window.fcToast('Lengkapi data wajib pada langkah ini sebelum melanjutkan.', 'error');
					return;
				}
				var next = parseInt(btn.getAttribute('data-next'), 10);
				goToStep(next);
			});
		});

		form.querySelectorAll('.fc-prev-step').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var prev = parseInt(btn.getAttribute('data-prev'), 10);
				goToStep(prev);
			});
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validateStep(1)) {
				goToStep(1);
				window.fcToast('Periksa kembali data pelatihan pada Langkah 1.', 'error');
				return;
			}
			if (!validateStep(2)) {
				goToStep(2);
				window.fcToast('Periksa kembali data kontak PIC pada Langkah 2.', 'error');
				return;
			}

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.querySelector('.fc-btn-label').textContent = 'Mengirim...';
			}
			if (alertBox) alertBox.hidden = true;

			var body = new FormData(form);
			body.append('action', 'fc_submit_pendaftaran');
			body.append('nonce', fcThemeConfig.nonce || '');

			fetch(fcThemeConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			})
				.then(function (res) { return res.json(); })
				.then(function (json) {
					if (!json || !json.success) {
						var errMsg = (json && json.data && json.data.message) ? json.data.message : 'Gagal mengirim pendaftaran.';
						if (alertBox) {
							alertBox.className = 'fc-form-alert is-error';
							alertBox.textContent = errMsg;
							alertBox.hidden = false;
						}
						window.fcToast(errMsg, 'error');
						return;
					}

					var okMsg = json.data.message || 'Pendaftaran berhasil dikirim!';
					var successText = document.getElementById('fc-ms-success-text');
					if (successText) {
						successText.textContent = okMsg + ' (No. Registrasi #' + json.data.registration_id + ')';
					}
					if (wrapper) wrapper.hidden = true;
					if (successPane) successPane.hidden = false;
					window.fcToast(okMsg, 'success');
				})
				.catch(function () {
					window.fcToast('Terjadi kesalahan jaringan. Silakan coba kembali.', 'error');
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.querySelector('.fc-btn-label').textContent = 'Kirim Pendaftaran';
					}
				});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				form.reset();
				if (wrapper) wrapper.hidden = false;
				if (successPane) successPane.hidden = true;
				goToStep(1);
			});
		}
	}

	window.fcObserveCards = function () {
		var cards = document.querySelectorAll('.fc-card:not(.is-visible)');
		if (!cards.length) {
			return;
		}

		if (!('IntersectionObserver' in window)) {
			cards.forEach(function (card) {
				card.classList.add('is-visible');
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08 }
		);

		cards.forEach(function (card, idx) {
			card.style.transitionDelay = Math.min(idx % 6, 5) * 45 + 'ms';
			observer.observe(card);
		});
	};

	document.addEventListener('DOMContentLoaded', function () {
		document.documentElement.classList.add('fc-js-ready');
		initHeaderScroll();
		initMobileDrawer();
		initSearchModal();
		initCatalogFilterAndPagination();
		initDetailPageInteractions();
		initMultiStepForm();
		window.fcObserveCards();
	});
})();
