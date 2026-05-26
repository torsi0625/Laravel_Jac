console.log('professori-snippet-json loaded');
document.addEventListener('DOMContentLoaded', function () {
	var tbody = document.getElementById('data-tbody');
	var form = document.getElementById('search-professori-form');
	var sidebar = document.getElementById('edit-sidebar');
	var sidebarClose = document.getElementById('sidebar-close');
	var sidebarCancel = document.getElementById('sidebar-cancel');
	var editForm = document.getElementById('edit-professore-form');
	var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

	if (!tbody || !form) return;

	function renderRows(professori) {
		if (!professori || professori.length === 0) {
			return '<tr><td colspan="6" style="text-align:center;">Nessun professore trovato</td></tr>';
		}

		return professori.map(function (p) {
			return (
				'<tr>' +
				'<td>' + p.matricola + '</td>' +
				'<td>' + p.nome + '</td>' +
				'<td>' + p.cognome + '</td>' +
				'<td>' + (p.materia || '') + '</td>' +
				'<td>' + p.data_nascita + '</td>' +
				'<td>' +
					'<div class="action-links">' +
						'<a href="/professore/' + p.matricola + '" class="action-link view">Vai ai dati</a>' +
						'<a href="/modifica_professore/' + p.matricola + '" class="action-link edit">Modifica</a>' +
						'<button type="button" data-matricola="' + p.matricola + '" class="action-link delete">Elimina</button>' +
					'</div>' +
				'</td>' +
				'</tr>'
			);
		}).join('');
	}

	function fetchJson(url, opts) {
		return fetch(url, opts).then(function (response) {
			if (!response.ok) return response.json().then(function (j) { throw j; });
			return response.json();
		});
	}

	function fetchProfessoriJson(url) {
		return fetchJson(url, { method: 'GET', headers: { 'Accept': 'application/json' } });
	}

	var currentPage = (function () {
		try {
			var p = new URL(window.location.href).searchParams.get('page');
			return p ? parseInt(p, 10) : 1;
		} catch (e) {
			return 1;
		}
	})();
	var currentSortField = 'matricola';
	var currentSortDir = 'asc';

	function updateSortUI() {
		var buttons = document.querySelectorAll('.sort-toggle');
		buttons.forEach(function (btn) {
			var field = btn.getAttribute('data-field');
			var icon = btn.querySelector('.sort-arrow');
			btn.classList.toggle('active', field === currentSortField);
			btn.setAttribute('aria-sort', field === currentSortField ? currentSortDir : 'none');
			if (icon) icon.textContent = field === currentSortField ? (currentSortDir === 'asc' ? '▲' : '▼') : '↕';
		});
	}

	function attachSortHandlers() {
		var buttons = document.querySelectorAll('.sort-toggle');
		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var field = btn.getAttribute('data-field');
				if (currentSortField === field) {
					currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
				} else {
					currentSortField = field;
					currentSortDir = 'asc';
				}
				currentPage = 1;
				updateSortUI();
				loadProfessoriJson(currentPage);
			});
		});
	}

	function attachPaginationHandlers() {
		var paginationContainer = document.querySelector('.pagination-container');
		if (!paginationContainer) return;
		var links = paginationContainer.querySelectorAll('a');
		links.forEach(function (a) {
			a.addEventListener('click', function (ev) {
				ev.preventDefault();
				try {
					var href = a.getAttribute('href');
					var url = new URL(href, window.location.origin);
					var page = url.searchParams.get('page') || 1;
					currentPage = parseInt(page, 10) || 1;
					loadProfessoriJson(currentPage);
				} catch (err) {
					console.error('Pagination parse error', err);
				}
			});
		});
	}

	function loadProfessoriJson(page) {
		if (page) currentPage = page;
		var ricerca = (document.querySelector('input[name="ricerca"]') || { value: '' }).value || '';
		var params = new URLSearchParams();
		if (ricerca.trim() !== '') params.append('ricerca', ricerca.trim());
		if (currentPage && currentPage > 1) params.append('page', currentPage);
		if (currentSortField) params.append('sort', currentSortField);
		if (currentSortDir) params.append('dir', currentSortDir);
		var url = '/api/professoriSnippetJson' + (params.toString() ? '?' + params.toString() : '');

		var loaderTbody = document.getElementById('loader-tbody');
		var loader = document.getElementById('table-loader');
		if (loaderTbody) loaderTbody.style.display = 'table-row-group';
		if (loader) { loader.style.display = 'block'; loader.setAttribute('aria-hidden', 'false'); }
		tbody.innerHTML = '';

		return fetchProfessoriJson(url)
			.then(function (data) {
				if (loader) { loader.style.display = 'none'; loader.setAttribute('aria-hidden', 'true'); }
				if (loaderTbody) loaderTbody.style.display = 'none';
				tbody.innerHTML = renderRows(data.data);
				var paginationContainer = document.querySelector('.pagination-container');
				if (paginationContainer) {
					paginationContainer.innerHTML = data.links || '';
					attachPaginationHandlers();
				}
				updateSortUI();
				return data;
			})
			.catch(function (error) {
				if (loader) { loader.style.display = 'none'; loader.setAttribute('aria-hidden', 'true'); }
				if (loaderTbody) loaderTbody.style.display = 'none';
				console.error('Errore durante il caricamento dei professori:', error);
				tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Errore nel caricamento dei dati</td></tr>';
				throw error;
			});
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		currentPage = 1;
		loadProfessoriJson(currentPage);
	});

	document.addEventListener('click', function (e) {
		var editBtn = e.target.closest('.action-link.edit');
		var viewBtn = e.target.closest('.action-link.view');
		var deleteBtn = e.target.closest('.action-link.delete');
		if (editBtn) {
			e.preventDefault();
			var editParts = (editBtn.getAttribute('href') || '').split('/');
			openSidebar(editParts[editParts.length - 1], 'edit');
			return;
		}
		if (viewBtn) {
			e.preventDefault();
			var viewParts = (viewBtn.getAttribute('href') || '').split('/');
			openSidebar(viewParts[viewParts.length - 1], 'view');
			return;
		}
		if (deleteBtn) {
			e.preventDefault();
			openConfirmModal(deleteBtn.getAttribute('data-matricola'));
		}
	});

	var openAddBtn = document.getElementById('open-add-button');
	if (openAddBtn) {
		openAddBtn.addEventListener('click', function (ev) {
			ev.preventDefault();
			openSidebar(null, 'create');
		});
	}

	var confirmModal = document.getElementById('confirm-modal');
	var confirmCancel = document.getElementById('confirm-cancel');
	var confirmDelete = document.getElementById('confirm-delete');
	var pendingDeleteMatricola = null;

	function openConfirmModal(matricola) {
		pendingDeleteMatricola = matricola;
		if (!confirmModal) return;
		confirmModal.style.display = 'flex';
		var msg = document.getElementById('confirm-message');
		if (msg) msg.textContent = 'Sei sicuro di voler eliminare il professore con matricola ' + matricola + '?';
		if (confirmCancel) confirmCancel.focus();
	}

	function closeConfirmModal() {
		if (!confirmModal) return;
		confirmModal.style.display = 'none';
		pendingDeleteMatricola = null;
	}

	if (confirmCancel) {
		confirmCancel.addEventListener('click', function (e) {
			e.preventDefault();
			closeConfirmModal();
		});
	}

	if (confirmDelete) {
		confirmDelete.addEventListener('click', function (e) {
			e.preventDefault();
			if (!pendingDeleteMatricola) return closeConfirmModal();
			var url = '/api/professore/' + encodeURIComponent(pendingDeleteMatricola);
			confirmDelete.disabled = true;
			confirmDelete.textContent = 'Eliminando...';
			fetchJson(url, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } })
				.then(function () {
					confirmDelete.disabled = false;
					confirmDelete.textContent = 'Elimina';
					closeConfirmModal();
					loadProfessoriJson(currentPage);
				})
				.catch(function (err) {
					confirmDelete.disabled = false;
					confirmDelete.textContent = 'Elimina';
					console.error('Errore eliminazione:', err);
					alert((err && err.message) || 'Errore durante l\'eliminazione');
				});
		});
	}

	function getSidebarLoader() {
		return document.getElementById('sidebar-loader');
	}

	function showSidebarLoader() {
		var loader = getSidebarLoader();
		if (loader) {
			loader.style.display = 'flex';
			loader.setAttribute('aria-hidden', 'false');
		}
		if (sidebar) {
			sidebar.classList.add('loading');
			sidebar.classList.add('open');
			sidebar.setAttribute('aria-hidden', 'false');
		}
		try {
			if (editForm) editForm.style.display = 'none';
		} catch (e) {
			console.warn('showSidebarLoader(prof): cannot hide editForm', e);
		}
	}

	function hideSidebarLoader() {
		var loader = getSidebarLoader();
		if (loader) {
			loader.style.display = 'none';
			loader.setAttribute('aria-hidden', 'true');
		}
		if (sidebar) {
			sidebar.classList.remove('loading');
		}
		try {
			if (editForm) editForm.style.display = '';
		} catch (e) {
			console.warn('hideSidebarLoader(prof): cannot show editForm', e);
		}
	}

	function openSidebar(matricola, mode) {
		mode = mode || 'edit';
		if (!sidebar) return;
		var matricolaGroup = document.getElementById('matricola-group');
		var saveBtn = document.getElementById('sidebar-save');
		var header = sidebar.querySelector('.sidebar-header h2');
		clearFieldErrors();

		if (mode === 'create') {
			if (editForm) editForm.setAttribute('data-mode', 'create');
			document.getElementById('edit-matricola').value = '';
			document.getElementById('edit-nome').value = '';
			document.getElementById('edit-cognome').value = '';
			document.getElementById('edit-materia').value = '';
			document.getElementById('edit-data_nascita').value = '';
			header.textContent = 'Aggiungi Professore';
			if (matricolaGroup) matricolaGroup.style.display = 'none';
			if (saveBtn) saveBtn.style.display = '';
			sidebar.classList.add('open');
			sidebar.setAttribute('aria-hidden', 'false');
			return;
		}

		showSidebarLoader();

		fetchJson('/api/professore/' + encodeURIComponent(matricola), { headers: { 'Accept': 'application/json' } })
			.then(function (data) {
				hideSidebarLoader();
				if (editForm) editForm.setAttribute('data-mode', mode === 'view' ? 'view' : 'edit');
				document.getElementById('edit-matricola').value = data.matricola || '';
				document.getElementById('edit-nome').value = data.nome || '';
				document.getElementById('edit-cognome').value = data.cognome || '';
				document.getElementById('edit-materia').value = data.materia || '';
				document.getElementById('edit-data_nascita').value = data.data_nascita || '';

				if (mode === 'view') {
					header.textContent = 'Dettagli Professore';
					document.getElementById('edit-nome').setAttribute('disabled', 'disabled');
					document.getElementById('edit-cognome').setAttribute('disabled', 'disabled');
					document.getElementById('edit-materia').setAttribute('disabled', 'disabled');
					document.getElementById('edit-data_nascita').setAttribute('disabled', 'disabled');
					if (saveBtn) saveBtn.style.display = 'none';
					if (matricolaGroup) matricolaGroup.style.display = '';
				} else {
					header.textContent = 'Modifica Professore';
					document.getElementById('edit-nome').removeAttribute('disabled');
					document.getElementById('edit-cognome').removeAttribute('disabled');
					document.getElementById('edit-materia').removeAttribute('disabled');
					document.getElementById('edit-data_nascita').removeAttribute('disabled');
					if (saveBtn) saveBtn.style.display = '';
					if (matricolaGroup) matricolaGroup.style.display = '';
				}

				sidebar.classList.add('open');
				sidebar.setAttribute('aria-hidden', 'false');
				setTimeout(function () {
					if (mode === 'view') {
						document.getElementById('sidebar-close').focus();
					} else {
						var first = document.getElementById('edit-nome');
						if (first) first.focus();
					}
				}, 50);
			})
			.catch(function (err) {
				hideSidebarLoader();
				console.error('Errore caricamento professore:', err);
				alert('Impossibile caricare i dati del professore');
				closeSidebar();
			});
	}

	function closeSidebar() {
		hideSidebarLoader();
		if (!sidebar) return;
		try {
			var active = document.activeElement;
			if (active && sidebar.contains(active)) {
				active.blur();
			}
		} catch (e) {}
		sidebar.classList.remove('open');
		sidebar.setAttribute('aria-hidden', 'true');
		var saveBtn = document.getElementById('sidebar-save');
		var header = sidebar.querySelector('.sidebar-header h2');
		header.textContent = 'Modifica Professore';
		document.getElementById('edit-nome').removeAttribute('disabled');
		document.getElementById('edit-cognome').removeAttribute('disabled');
		document.getElementById('edit-materia').removeAttribute('disabled');
		document.getElementById('edit-data_nascita').removeAttribute('disabled');
		if (saveBtn) saveBtn.style.display = '';
		if (editForm) editForm.removeAttribute('data-mode');
		var matricolaGroup = document.getElementById('matricola-group');
		if (matricolaGroup) matricolaGroup.style.display = '';
	}

	if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
	if (sidebarCancel) sidebarCancel.addEventListener('click', closeSidebar);

	if (editForm) {
		editForm.addEventListener('submit', function (e) {
			e.preventDefault();
			clearFieldErrors();
			var mode = editForm.getAttribute('data-mode') || 'edit';
			var matricola = document.getElementById('edit-matricola').value;
			var url = '/api/professore' + (mode === 'edit' ? ('/' + encodeURIComponent(matricola)) : '');
			var method = mode === 'edit' ? 'PUT' : 'POST';
			var payload = {
				nome: document.getElementById('edit-nome').value.trim(),
				cognome: document.getElementById('edit-cognome').value.trim(),
				materia: document.getElementById('edit-materia').value.trim(),
				data_nascita: document.getElementById('edit-data_nascita').value
			};

			var hasErrors = false;
			if (!payload.nome) { showFieldError('nome', 'Il nome e obbligatorio.'); hasErrors = true; }
			if (!payload.cognome) { showFieldError('cognome', 'Il cognome e obbligatorio.'); hasErrors = true; }
			if (!payload.materia) { showFieldError('materia', 'La materia e obbligatoria.'); hasErrors = true; }
			if (!payload.data_nascita) { showFieldError('data_nascita', 'La data di nascita e obbligatoria.'); hasErrors = true; }
			if (hasErrors) {
				var firstError = document.querySelector('.field-error[style*="display: block"]');
				if (firstError) {
					var id = firstError.id.replace('error-', 'edit-');
					var el = document.getElementById(id);
					if (el) el.focus();
				}
				return;
			}

			var saveBtn = document.getElementById('sidebar-save');
			var originalSaveText = saveBtn ? saveBtn.innerHTML : 'Salva';
			if (saveBtn) {
				saveBtn.disabled = true;
				saveBtn.innerHTML = 'Salvando...';
			}

			fetchJson(url, {
				method: method,
				headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
				body: JSON.stringify(payload)
			})
				.then(function () {
					if (saveBtn) {
						saveBtn.disabled = false;
						saveBtn.innerHTML = originalSaveText;
					}
					closeSidebar();
					loadProfessoriJson(currentPage);
				})
				.catch(function (err) {
					if (saveBtn) {
						saveBtn.disabled = false;
						saveBtn.innerHTML = originalSaveText;
					}
					if (err && err.errors) {
						Object.keys(err.errors).forEach(function (f) {
							showFieldError(f.replace('.', '_'), err.errors[f].join(' '));
						});
						var firstError = document.querySelector('.field-error[style*="display: block"]');
						if (firstError) {
							var id = firstError.id.replace('error-', 'edit-');
							var el = document.getElementById(id);
							if (el) el.focus();
						}
						return;
					}
					console.error('Errore salvataggio:', err);
					alert((err && err.message) || 'Errore durante il salvataggio');
				});
		});
	}

	var matricolaInput = document.getElementById('edit-matricola');
	var matricolaNote = document.getElementById('matricola-note');
	if (matricolaInput && matricolaNote) {
		var showMatNote = function () {
			matricolaNote.style.display = 'block';
			clearTimeout(matricolaNote._timer);
			matricolaNote._timer = setTimeout(function () {
				matricolaNote.style.display = 'none';
			}, 2500);
		};
		matricolaInput.addEventListener('focus', showMatNote);
		matricolaInput.addEventListener('keydown', function (e) {
			e.preventDefault();
			showMatNote();
		});
	}

	function showFieldError(name, message) {
		var el = document.getElementById('error-' + name);
		if (!el) return;
		el.textContent = message;
		el.style.display = 'block';
	}

	function clearFieldErrors() {
		['nome', 'cognome', 'materia', 'data_nascita'].forEach(function (n) {
			var el = document.getElementById('error-' + n);
			if (el) {
				el.style.display = 'none';
				el.textContent = '';
			}
		});
	}

	attachSortHandlers();
	updateSortUI();
	loadProfessoriJson();
});
