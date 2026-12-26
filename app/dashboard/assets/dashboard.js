/* ============================================================================
   NESVRA Dashboard Interactions (app/dashboard/assets/dashboard.js)
   - Collapsible sidebar dropdown accordions
   - Sliding orange active pill (.nv-side__pill)
   - Desktop collapse toggle (268px <-> 84px, saved in localStorage)
   - Mobile slide-over drawer
   - Light / Dark theme toggle
   - Command / Quick Jump search (⌘K / Ctrl+K)
   - Reusable sliding .nv-seg__thumb and .nv-tabs__line helpers
   ============================================================================ */
(function () {
	'use strict';

	if (window.__nvDashInit) {
		console.warn('[NESVRA dashboard.js] Duplicate script load prevented.');
		return;
	}
	window.__nvDashInit = true;

	const nvSafe = (label, fn) => {
		try {
			return fn();
		} catch (err) {
			console.error('[NESVRA dashboard.js] ' + label + ' failed:', err);
		}
	};

	const doc = document.documentElement;
	const SIDE_KEY = 'nv_dash_side';
	const THEME_KEY = 'nv_dash_theme';

	/* 1. Theme Toggle */
	const themeBtn = document.querySelector('[data-nv-theme]');
	function syncThemeIcon() {
		if (!themeBtn) return;
		const isDark = doc.getAttribute('data-theme') === 'dark';
		themeBtn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
		themeBtn.innerHTML = isDark
			? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/></svg>'
			: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
	}
	syncThemeIcon();
	themeBtn?.addEventListener('click', () => {
		const next = doc.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
		doc.setAttribute('data-theme', next);
		try { localStorage.setItem(THEME_KEY, next); } catch (e) {}
		syncThemeIcon();
	});

	/* 2. Sidebar Collapse (Desktop) */
	const side = document.getElementById('nv-side');
	const sideToggle = document.querySelector('[data-nv-side-toggle]');
	const backdrop = document.getElementById('nv-side-backdrop');
	const menuBtn = document.querySelector('[data-nv-menu-open]');

	function positionActivePill() {
		const nav = document.querySelector('.nv-side__nav');
		const pill = document.querySelector('.nv-side__pill');
		if (!nav || !pill) return;
		const active = nav.querySelector('.nv-nav-row.is-active, .nv-nav-row[aria-current="page"]');
		if (!active) {
			pill.style.opacity = '0';
			return;
		}
		const nr = nav.getBoundingClientRect();
		const ar = active.getBoundingClientRect();
		const y = ar.top - nr.top;
		pill.style.height = `${ar.height}px`;
		pill.style.transform = `translate3d(0, ${y}px, 0)`;
		pill.style.opacity = '1';
	}

	sideToggle?.addEventListener('click', () => {
		const shut = doc.classList.toggle('nv-side-shut');
		try { localStorage.setItem(SIDE_KEY, shut ? '1' : '0'); } catch (e) {}
		setTimeout(positionActivePill, 40);
		setTimeout(positionActivePill, 380);
	});

	/* 3. Mobile Drawer */
	function setDrawer(open) {
		if (!side || !backdrop) return;
		side.classList.toggle('is-open', open);
		backdrop.classList.toggle('is-open', open);
		document.body.style.overflow = open ? 'hidden' : '';
	}
	menuBtn?.addEventListener('click', () => setDrawer(true));
	backdrop?.addEventListener('click', () => setDrawer(false));

	/* 4. Collapsible Sidebar Dropdown Accordions */
	nvSafe('sidebar-dropdowns', () => {
		const dds = Array.from(document.querySelectorAll('.nv-dd'));
		if (!dds.length) {
			console.warn('[NESVRA dashboard.js] No .nv-dd dropdown containers found.');
			return;
		}
		dds.forEach((dd, idx) => {
			const trigger = dd.querySelector('[data-nv-dd-toggle]');
			if (!trigger) {
				console.warn('[NESVRA dashboard.js] Missing [data-nv-dd-toggle] in .nv-dd #' + idx);
				return;
			}
			trigger.addEventListener('click', () => {
				nvSafe('sidebar-dropdown-toggle', () => {
					if (doc.classList.contains('nv-side-shut') && window.innerWidth >= 1024) {
						doc.classList.remove('nv-side-shut');
						try { localStorage.setItem(SIDE_KEY, '0'); } catch (e) { console.error('[NESVRA dashboard.js] localStorage write failed:', e); }
						dd.setAttribute('data-open', 'true');
						trigger.setAttribute('aria-expanded', 'true');
						setTimeout(positionActivePill, 360);
						return;
					}
					const isOpen = dd.getAttribute('data-open') === 'true';
					dd.setAttribute('data-open', isOpen ? 'false' : 'true');
					trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
					setTimeout(positionActivePill, 330);
				});
			});
		});
	});

	/* Initial pill sync */
	window.addEventListener('load', positionActivePill);
	window.addEventListener('resize', positionActivePill);
	requestAnimationFrame(positionActivePill);

	/* 5. Profile Dropdown Menu (Tostra .mebtn style) */
	const prof = document.getElementById('nv-prof');
	const profBtn = prof?.querySelector('[data-nv-prof-toggle]');
	function setProf(open) {
		if (!prof || !profBtn) return;
		prof.classList.toggle('is-open', open);
		profBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	profBtn?.addEventListener('click', (e) => {
		e.stopPropagation();
		setProf(!prof.classList.contains('is-open'));
	});
	document.addEventListener('click', (e) => {
		if (prof && !prof.contains(e.target)) setProf(false);
	});

	/* 6. Real-Time Synced Notifications (Header Popup + Sidebar Badge + Full Page) */
	const NTF_KEY = 'nv_notifs_state_v1';
	const ntfPop = document.getElementById('nv-ntf-pop');
	const ntfBtn = ntfPop?.querySelector('[data-nv-ntf-toggle]');
	const ntfPage = document.getElementById('nv-ntf-page');

	function loadNtfState() {
		try {
			const s = JSON.parse(localStorage.getItem(NTF_KEY) || '{}');
			return {
				read: Array.isArray(s.read) ? s.read : [],
				unread: Array.isArray(s.unread) ? s.unread : [],
				deleted: Array.isArray(s.deleted) ? s.deleted : [],
			};
		} catch (e) {
			return { read: [], unread: [], deleted: [] };
		}
	}
	function saveNtfState(s) {
		try { localStorage.setItem(NTF_KEY, JSON.stringify(s)); } catch (e) {}
	}
	function isUnread(id, initialUnread, state) {
		if (state.deleted.includes(id)) return false;
		if (state.read.includes(id)) return false;
		if (state.unread.includes(id)) return true;
		return initialUnread;
	}

	const popItems = Array.from(document.querySelectorAll('[data-ntf-pop-id]'));
	const pageRows = Array.from(document.querySelectorAll('[data-ntf-id]'));
	const seedMap = {};
	popItems.forEach((el) => { seedMap[el.dataset.ntfPopId] = el.classList.contains('is-unread'); });
	pageRows.forEach((el) => { seedMap[el.dataset.ntfId] = el.classList.contains('is-unread'); });

	let activeNtfCat = 'all';

	function syncNotifications() {
		const state = loadNtfState();
		let unreadCount = 0;

		Object.keys(seedMap).forEach((id) => {
			if (isUnread(id, seedMap[id], state)) unreadCount++;
		});

		/* Sync sidebar & pill badges (hide completely when 0) */
		document.querySelectorAll('[data-nv-unread-badge]').forEach((el) => {
			el.textContent = String(unreadCount);
			if (el.classList.contains('nv-nav-count')) {
				el.style.display = unreadCount > 0 ? '' : 'none';
			}
		});
		document.querySelectorAll('[data-nv-unread-dot]').forEach((el) => {
			el.style.display = unreadCount > 0 ? '' : 'none';
		});

		/* Sync header bell popup items */
		popItems.forEach((el) => {
			const id = el.dataset.ntfPopId;
			el.style.display = state.deleted.includes(id) ? 'none' : '';
			el.classList.toggle('is-unread', isUnread(id, seedMap[id], state));
		});

		/* Sync full inbox page rows & groups */
		if (ntfPage) {
			let shown = 0;
			pageRows.forEach((row) => {
				const id = row.dataset.ntfId;
				const cat = row.dataset.ntfCat;
				const del = state.deleted.includes(id);
				const unr = isUnread(id, seedMap[id], state);
				row.classList.toggle('is-unread', unr);
				const show = !del && (activeNtfCat === 'all' || (activeNtfCat === 'unread' ? unr : cat === activeNtfCat));
				row.style.display = show ? '' : 'none';
				if (show) shown++;
			});
			document.querySelectorAll('[data-ntf-group]').forEach((grp) => {
				const anyVis = Array.from(grp.querySelectorAll('[data-ntf-id]')).some((r) => r.style.display !== 'none');
				grp.style.display = anyVis ? '' : 'none';
			});
			const card = document.getElementById('nv-ntf-card');
			const empty = document.getElementById('nv-ntf-empty');
			if (card) card.style.display = shown > 0 ? '' : 'none';
			if (empty) empty.hidden = shown > 0;
		}
	}

	function markRead(id, read = true) {
		const state = loadNtfState();
		state.read = state.read.filter((x) => x !== id);
		state.unread = state.unread.filter((x) => x !== id);
		if (read) state.read.push(id); else state.unread.push(id);
		saveNtfState(state);
		syncNotifications();
	}

	function markAllRead() {
		const state = loadNtfState();
		state.unread = [];
		state.read = Array.from(new Set([...state.read, ...Object.keys(seedMap)]));
		saveNtfState(state);
		syncNotifications();
	}

	function deleteNtf(id) {
		const state = loadNtfState();
		if (!state.deleted.includes(id)) state.deleted.push(id);
		saveNtfState(state);
		syncNotifications();
	}

	function setNtfPop(open) {
		if (!ntfPop || !ntfBtn) return;
		ntfPop.classList.toggle('is-open', open);
		ntfBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	ntfBtn?.addEventListener('click', (e) => {
		e.stopPropagation();
		setProf(false);
		setNtfPop(!ntfPop.classList.contains('is-open'));
	});
	document.addEventListener('click', (e) => {
		if (ntfPop && !ntfPop.contains(e.target)) setNtfPop(false);
	});
	document.querySelectorAll('[data-nv-mark-all]').forEach((b) => {
		b.addEventListener('click', (e) => { e.stopPropagation(); markAllRead(); });
	});
	popItems.forEach((el) => {
		el.addEventListener('click', () => markRead(el.dataset.ntfPopId, true));
	});

	/* Full Page Interactions */
	if (ntfPage) {
		const catBtns = Array.from(ntfPage.querySelectorAll('button[data-ntf-cat]'));
		catBtns.forEach((b) => {
			b.addEventListener('click', () => {
				activeNtfCat = b.dataset.ntfCat || 'all';
				catBtns.forEach((x) => {
					x.classList.toggle('is-active', x === b);
					x.setAttribute('aria-selected', x === b ? 'true' : 'false');
				});
				syncNotifications();
			});
		});
		document.getElementById('nv-ntf-reset')?.addEventListener('click', () => {
			activeNtfCat = 'all';
			catBtns.forEach((x, i) => {
				x.classList.toggle('is-active', i === 0);
				x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
			});
			syncNotifications();
		});

		const modal = document.getElementById('nv-ntf-modal');
		const nmCat = document.getElementById('nv-nm-cat');
		const nmId = document.getElementById('nv-nm-id');
		const nmTitle = document.getElementById('nv-nm-title');
		const nmTime = document.getElementById('nv-nm-time');
		const nmBody = document.getElementById('nv-nm-body');
		const nmCta = document.getElementById('nv-nm-cta');
		const nmUnread = document.getElementById('nv-nm-unread');
		let currentOpenId = null;

		const closeNtfModal = () => { modal?.classList.remove('is-open'); modal?.setAttribute('aria-hidden', 'true'); };
		document.getElementById('nv-nm-close')?.addEventListener('click', closeNtfModal);
		modal?.addEventListener('click', (e) => { if (e.target === modal) closeNtfModal(); });
		nmUnread?.addEventListener('click', () => {
			if (!currentOpenId) return;
			markRead(currentOpenId, false);
			closeNtfModal();
		});

		pageRows.forEach((row) => {
			const id = row.dataset.ntfId;
			row.querySelector('[data-ntf-open]')?.addEventListener('click', () => {
				try {
					const data = JSON.parse(row.dataset.ntfJson);
					currentOpenId = id;
					markRead(id, true);
					nmCat.textContent = data.cat;
					nmId.textContent = data.id;
					nmTitle.textContent = data.title;
					nmTime.textContent = data.time;
					nmBody.textContent = data.body;
					nmCta.textContent = data.cta || 'Open';
					nmCta.href = data.href || '#';
					modal.classList.add('is-open');
					modal.setAttribute('aria-hidden', 'false');
				} catch (err) {
					console.error('[NESVRA dashboard.js] Failed to parse notification payload:', err);
				}
			});
			row.querySelector('[data-ntf-toggle-read]')?.addEventListener('click', (e) => {
				e.stopPropagation();
				const unr = row.classList.contains('is-unread');
				markRead(id, unr);
			});
			row.querySelector('[data-ntf-delete]')?.addEventListener('click', (e) => {
				e.stopPropagation();
				deleteNtf(id);
			});
		});
	}

	syncNotifications();

	/* 7. Quick Search / Command Palette (⌘K / Ctrl+K) */
	const finder = document.getElementById('nv-finder');
	const finderInput = document.getElementById('nv-finder-input');
	const finderItems = Array.from(document.querySelectorAll('[data-nv-finder-item]'));

	function setFinder(open) {
		if (!finder) return;
		finder.classList.toggle('is-open', open);
		if (open) {
			setProf(false);
			finderInput.value = '';
			finderItems.forEach((el) => el.style.display = 'flex');
			setTimeout(() => finderInput?.focus(), 30);
		}
	}

	document.querySelectorAll('[data-nv-finder-open]').forEach((btn) => {
		btn.addEventListener('click', () => setFinder(true));
	});
	finder?.addEventListener('click', (e) => {
		if (e.target === finder) setFinder(false);
	});
	document.addEventListener('keydown', (e) => {
		if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
			e.preventDefault();
			setFinder(!finder?.classList.contains('is-open'));
		} else if (e.key === 'Escape') {
			setFinder(false);
			setDrawer(false);
			setProf(false);
		}
	});

	finderInput?.addEventListener('input', () => {
		const q = finderInput.value.trim().toLowerCase();
		finderItems.forEach((el) => {
			const hit = !q || el.textContent.toLowerCase().includes(q);
			el.style.display = hit ? 'flex' : 'none';
		});
	});

	/* 6. Reusable Sliding Segmented Control (.nv-seg) */
	document.querySelectorAll('.nv-seg').forEach((seg) => {
		const thumb = seg.querySelector('.nv-seg__thumb');
		const btns = Array.from(seg.querySelectorAll('button'));
		if (!thumb || !btns.length) return;
		function place() {
			const on = btns.find((b) => b.getAttribute('aria-pressed') === 'true') || btns[0];
			const sr = seg.getBoundingClientRect();
			const br = on.getBoundingClientRect();
			thumb.style.width = `${br.width}px`;
			thumb.style.transform = `translate3d(${br.left - sr.left - 4}px, 0, 0)`;
			thumb.style.opacity = '1';
		}
		btns.forEach((b) => {
			b.addEventListener('click', () => {
				btns.forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
				place();
			});
		});
		requestAnimationFrame(place);
		window.addEventListener('resize', place);
	});

	/* 7. Reusable Sliding Underline Tabs (.nv-tabs) */
	document.querySelectorAll('.nv-tabs').forEach((bar) => {
		const line = bar.querySelector('.nv-tabs__line');
		const items = Array.from(bar.querySelectorAll('a, button'));
		if (!line || !items.length) return;
		function place() {
			const on = items.find((el) => el.getAttribute('aria-current') === 'page' || el.getAttribute('aria-selected') === 'true') || items[0];
			const br = bar.getBoundingClientRect();
			const er = on.getBoundingClientRect();
			line.style.width = `${er.width}px`;
			line.style.transform = `translate3d(${er.left - br.left + bar.scrollLeft}px, 0, 0)`;
			line.style.opacity = '1';
		}
		items.forEach((el) => {
			if (el.tagName === 'BUTTON') {
				el.addEventListener('click', () => {
					items.forEach((x) => x.setAttribute('aria-selected', x === el ? 'true' : 'false'));
					place();
				});
			}
		});
		requestAnimationFrame(place);
		window.addEventListener('resize', place);
	});

	/* 8. Universal Table Pagination Engine (consistent Prev / 1..N / Next under tables) */
	(function initUniversalPagination() {
		const cards = Array.from(document.querySelectorAll('.nv-card--flush, .setcard--flush'));
		const skipIds = new Set(['nv-blk-qtable']);
		const managed = [];

		cards.forEach((card) => {
			if (card.querySelector('.nv-pager__btns:not([data-nv-auto-pager])')) return;
			const table = card.querySelector('.nv-table');
			if (!table) return;
			if (skipIds.has(table.id)) return;
			if (table.classList.contains('nv-cmp-table') || table.classList.contains('nv-tier-table')) return;
			const tbody = table.querySelector('tbody');
			if (!tbody) return;
			const wrap = table.closest('.nv-table-wrap') || table;

			let foot = card.querySelector('.nv-tablefoot');
			if (!foot) {
				foot = document.createElement('div');
				foot.className = 'nv-tablefoot';
				wrap.insertAdjacentElement('afterend', foot);
			}
			let info = foot.querySelector('span');
			if (!info) {
				info = document.createElement('span');
				info.className = 'nv-auto-pg-info';
				foot.appendChild(info);
			}
			let pager = foot.querySelector('[data-nv-auto-pager]');
			if (!pager) {
				pager = document.createElement('div');
				pager.className = 'nv-pager__btns';
				pager.setAttribute('data-nv-auto-pager', '1');
				foot.appendChild(pager);
			}

			managed.push({ card, table, tbody, foot, info, pager, page: 1, lastSig: '', guard: false });
		});

		if (!managed.length) return;

		const pageSize = () => (window.innerWidth >= 1024 ? 6 : 5);

		function updateOne(m, reset) {
			if (m.guard) return;
			m.guard = true;
			try {
				const allRows = Array.from(m.tbody.querySelectorAll('tr'));
				const matched = allRows.filter((tr) => tr.style.display !== 'none' && !tr.hidden);
				const sig = matched.length + ':' + allRows.length;
				if (reset || sig !== m.lastSig) {
					m.page = 1;
					m.lastSig = sig;
				}
				const total = matched.length;
				const per = pageSize();
				const pages = Math.max(1, Math.ceil(total / per));
				if (m.page > pages) m.page = pages;
				const start = (m.page - 1) * per;
				const end = start + per;

				allRows.forEach((tr) => tr.classList.remove('nv-pg-hide'));
				matched.forEach((tr, idx) => {
					if (idx < start || idx >= end) tr.classList.add('nv-pg-hide');
				});

				if (total === 0) {
					m.foot.style.display = 'none';
					m.pager.innerHTML = '';
					return;
				}
				m.foot.style.display = '';
				if (m.info.classList.contains('nv-auto-pg-info') || m.info.textContent.trim() === '' || /^Showing\s/i.test(m.info.textContent.trim())) {
					m.info.innerHTML = `Showing <b>${start + 1}–${Math.min(end, total)}</b> of <b>${total}</b> items`;
				}

				m.pager.innerHTML = '';
				const mk = (lbl, target, disabled, active) => {
					const b = document.createElement('button');
					b.type = 'button';
					b.className = 'nv-pg' + (active ? ' is-active' : '');
					b.textContent = lbl;
					b.disabled = disabled;
					b.addEventListener('click', (e) => {
						e.stopPropagation();
						m.page = target;
						updateOne(m, false);
					});
					return b;
				};
				m.pager.appendChild(mk('Prev', m.page - 1, m.page <= 1, false));
				for (let i = 1; i <= pages; i++) {
					m.pager.appendChild(mk(String(i), i, false, i === m.page));
				}
				m.pager.appendChild(mk('Next', m.page + 1, m.page >= pages, false));
			} finally {
				m.guard = false;
			}
		}

		managed.forEach((m) => {
			updateOne(m, true);
			let raf = 0;
			const schedule = (reset) => {
				if (m.guard || raf) return;
				raf = requestAnimationFrame(() => {
					raf = 0;
					updateOne(m, reset);
				});
			};
			if (window.MutationObserver) {
				const obs = new MutationObserver((muts) => {
					if (m.guard) return;
					const relevant = muts.some((mu) => mu.type === 'childList' || mu.attributeName === 'style' || mu.attributeName === 'hidden');
					if (relevant) schedule(false);
				});
				obs.observe(m.tbody, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'hidden'] });
			}
			m.card.addEventListener('input', () => schedule(true));
			m.card.addEventListener('change', () => schedule(true));
			m.card.addEventListener('click', (e) => {
				if (e.target.closest('[data-nv-auto-pager]')) return;
				if (e.target.closest('button')) schedule(false);
			});
		});

		window.addEventListener('resize', () => {
			managed.forEach((m) => updateOne(m, false));
		});
	})();

	/* 9. Automatic Mobile Card Table Labels (stamps data-label from <thead><th>) */
	window.nvSyncTableLabels = function (root) {
		const scope = root || document;
		scope.querySelectorAll('table.nv-table--cards').forEach((table) => {
			const headers = Array.from(table.querySelectorAll('thead th')).map((th) =>
				th.textContent.replace(/\s+/g, ' ').trim()
			);
			if (!headers.length) return;
			table.querySelectorAll('tbody tr').forEach((tr) => {
				const cells = Array.from(tr.children);
				cells.forEach((td, idx) => {
					if (idx === 0 || td.tagName !== 'TD') return;
					const lbl = headers[idx] || '';
					if (td.getAttribute('data-label') !== lbl) {
						td.setAttribute('data-label', lbl);
					}
				});
			});
		});
	};

	window.nvSyncTableLabels(document);

	if (window.MutationObserver) {
		document.querySelectorAll('table.nv-table--cards tbody').forEach((tbody) => {
			let queued = false;
			const obs = new MutationObserver(() => {
				if (queued) return;
				queued = true;
				requestAnimationFrame(() => {
					queued = false;
					window.nvSyncTableLabels(tbody.closest('table') || document);
				});
			});
			obs.observe(tbody, { childList: true });
		});
	}

	/* 9. Global Escape key closer for .nv-modal overlays */
	document.addEventListener('keydown', (e) => {
		if (e.key !== 'Escape') return;
		document.querySelectorAll('.nv-modal:not([hidden])').forEach((m) => {
			m.hidden = true;
		});
	});

	/* 10. Global Toast Notification System (window.nvToast) */
	window.nvToast = function (msg, tone) {
		const text = String(msg || '').trim();
		if (!text) return;
		let stack = document.getElementById('nv-toasts');
		if (!stack) {
			stack = document.createElement('div');
			stack.id = 'nv-toasts';
			stack.className = 'nv-toasts';
			stack.setAttribute('aria-live', 'polite');
			document.body.appendChild(stack);
		}
		const kind = tone === 'bad' ? 'is-bad' : (tone === 'warn' ? 'is-warn' : 'is-good');
		const icoSvg = kind === 'is-bad'
			? '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'
			: (kind === 'is-warn'
				? '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="12" y1="8" x2="12" y2="13"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
				: '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>');
		const el = document.createElement('div');
		el.className = `nv-toast ${kind}`;
		el.setAttribute('role', 'status');
		const ico = document.createElement('span');
		ico.className = 'nv-toast__ico';
		ico.innerHTML = icoSvg;
		const span = document.createElement('span');
		span.textContent = text;
		el.appendChild(ico);
		el.appendChild(span);
		stack.appendChild(el);
		const close = () => {
			if (el.classList.contains('is-out')) return;
			el.classList.add('is-out');
			setTimeout(() => el.remove(), 200);
		};
		el.addEventListener('click', close);
		setTimeout(close, 3600);
	};
})();
