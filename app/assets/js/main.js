// JavaScript for the standalone redesign workspace.


document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Initialize AOS (Animate On Scroll)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60,
            disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches
        });
    }

    // 3. eSIM Plan Comparison (binds to app/partials/esim-compare.php)
    const compareBar = document.querySelector('[data-compare-bar]');
    const plansScript = document.getElementById('esim-plans-data');
    if (compareBar && plansScript) {
        const plansList = JSON.parse(plansScript.textContent || '[]');
        const plansBySlug = Object.fromEntries(plansList.map((p) => [p.slug, p]));
        const countEl = compareBar.querySelector('[data-compare-n]');
        const labelEl = compareBar.querySelector('[data-compare-label]');
        const hintEl = compareBar.querySelector('[data-compare-hint]');
        const chipsEl = compareBar.querySelector('[data-compare-chips]');
        const goBtn = compareBar.querySelector('[data-compare-go]');
        const clearBtn = compareBar.querySelector('[data-compare-clear]');

        const toast = document.querySelector('[data-compare-toast]');
        const toastMsg = toast?.querySelector('[data-compare-toast-msg]');
        const modal = document.querySelector('[data-compare-modal]');
        const modalSub = modal?.querySelector('[data-compare-modal-sub]');
        const modalHead = modal?.querySelector('[data-compare-head]');
        const modalBody = modal?.querySelector('[data-compare-body]');

        let toastTimer = null;
        const showToast = (message) => {
            if (!toast) return;
            if (toastMsg) toastMsg.textContent = message;
            toast.hidden = false;
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.hidden = true;
            }, 2800);
        };

        const closeModal = () => {
            if (!modal || modal.hidden) return;
            modal.hidden = true;
            document.body.style.overflow = '';
        };

        const getPicked = () => Array.from(document.querySelectorAll('[data-compare]:checked'));

        const syncCompareBar = () => {
            const picked = getPicked();
            const count = picked.length;
            compareBar.hidden = count === 0;
            if (countEl) countEl.textContent = String(count);
            if (labelEl) labelEl.textContent = count === 1 ? 'plan selected' : 'plans selected';

            if (hintEl) {
                hintEl.textContent = count < 2
                    ? 'Select 1 more plan to compare side by side.'
                    : 'Ready to compare side by side.';
            }

            if (chipsEl) {
                chipsEl.innerHTML = picked.map((input) => {
                    const p = plansBySlug[input.value];
                    const label = p ? p.name : input.value;
                    return `<span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-white">
                        <span>${label}</span>
                        <button type="button" data-compare-remove="${input.value}" aria-label="Remove ${label}" class="cursor-pointer text-slate-300 transition hover:text-white">
                            <i class="ri-close-line text-xs leading-none"></i>
                        </button>
                    </span>`;
                }).join('');
            }

            if (goBtn) {
                const slugs = picked.map((p) => p.value).join(',');
                goBtn.href = `../compare?plans=${encodeURIComponent(slugs)}`;
                goBtn.setAttribute('aria-disabled', count < 2 ? 'true' : 'false');
            }
        };

        const openCompareModal = (plans) => {
            if (!modal || !modalHead || !modalBody) return;

            const rows = [
                ['Coverage', (p) => p.scope === 'global' ? 'Global (120+ destinations)' : (p.scope === 'regional' ? `${p.destination} region` : p.destination)],
                ['Data', (p) => p.data_gb > 0 ? `${p.data_gb} GB` : 'Unlimited (fair use)'],
                ['Validity', (p) => `${p.days} days`],
                ['Price', (p) => `$${Number(p.price).toFixed(2)}`],
                ['Price per GB', (p) => p.data_gb > 0 ? `$${(p.price / p.data_gb).toFixed(2)}` : 'Not applicable'],
                ['Speed', (p) => p.five_g ? '5G where available' : '4G'],
                ['Hotspot', (p) => p.hotspot ? 'Allowed' : 'Not allowed'],
                ['Networks', (p) => (p.networks || []).join(', ')],
            ];

            if (modalSub) {
                modalSub.textContent = `Side-by-side comparison of your ${plans.length} selected plans.`;
            }

            const headCols = plans.map((p) => `<th scope="col" class="px-4 py-3 text-left font-heading text-sm font-semibold text-dark">${p.name}</th>`).join('');
            modalHead.innerHTML = `<tr><th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-soft">Feature</th>${headCols}</tr>`;

            const bodyRows = rows.map(([label, fn]) => {
                const cells = plans.map((p) => `<td class="px-4 py-3 text-sm text-dark">${fn(p)}</td>`).join('');
                return `<tr class="border-t border-slate-100"><th scope="row" class="bg-[#FAF8F5] px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-soft">${label}</th>${cells}</tr>`;
            }).join('');

            const actionCells = plans.map((p) => `<td class="px-4 py-3.5"><a href="#esim-${p.slug}" data-compare-modal-close class="inline-flex items-center gap-1.5 rounded-full bg-royal px-4 py-2 text-xs font-semibold text-white transition hover:bg-electric"><span>Choose plan</span><i class="ri-arrow-right-up-line text-sm leading-none"></i></a></td>`).join('');
            modalBody.innerHTML = bodyRows + `<tr class="border-t border-slate-100"><th scope="row" class="bg-[#FAF8F5] px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-soft"><span class="sr-only">Actions</span></th>${actionCells}</tr>`;

            modal.hidden = false;
            document.body.style.overflow = 'hidden';
        };

        if (modal) {
            modal.addEventListener('click', (ev) => {
                if (ev.target === modal || ev.target.closest('[data-compare-modal-close]')) {
                    closeModal();
                }
            });
            document.addEventListener('keydown', (ev) => {
                if (ev.key === 'Escape') closeModal();
            });
        }

        document.addEventListener('change', (e) => {
            if (!e.target.matches('[data-compare]')) return;
            const picked = getPicked();
            if (picked.length > 3) {
                e.target.checked = false;
                showToast('You can compare up to 3 plans.');
                return;
            }
            syncCompareBar();
        });

        compareBar.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('[data-compare-remove]');
            if (removeBtn) {
                const slug = removeBtn.getAttribute('data-compare-remove');
                const input = document.querySelector(`[data-compare][value="${CSS.escape(slug)}"]`);
                if (input) input.checked = false;
                syncCompareBar();
            }
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                getPicked().forEach((input) => { input.checked = false; });
                syncCompareBar();
            });
        }

        if (goBtn) {
            goBtn.addEventListener('click', (e) => {
                const picked = getPicked();
                if (picked.length < 2) {
                    e.preventDefault();
                    return;
                }
                e.preventDefault();
                const selectedPlans = picked.map((input) => plansBySlug[input.value]).filter(Boolean);
                openCompareModal(selectedPlans);
            });
        }

        syncCompareBar();
    }

    // 4. Interactive Network Picker inside Airtime Phone Frame
    const phoneShell = document.querySelector('[data-wallet-balance]');
    if (phoneShell) {
        const phoneNetLabel = phoneShell.querySelector('[data-phone-net-label]');
        const netBtns = phoneShell.querySelectorAll('[data-phone-net-btn]');

        netBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                netBtns.forEach((b) => {
                    b.setAttribute('aria-pressed', 'false');
                    b.classList.remove('border-royal', 'bg-royal/[0.04]', 'ring-2', 'ring-royal/15');
                    b.classList.add('border-slate-200/80', 'bg-[#FAFBFD]');
                });
                btn.setAttribute('aria-pressed', 'true');
                btn.classList.remove('border-slate-200/80', 'bg-[#FAFBFD]');
                btn.classList.add('border-royal', 'bg-royal/[0.04]', 'ring-2', 'ring-royal/15');

                if (phoneNetLabel) phoneNetLabel.textContent = btn.dataset.netName || '';
            });
        });
    }

    // 5. Persistent Wishlist & Cart Store (localStorage) + Navbar Badge Sync
    const WISH_KEY = 'nv_wishlist';
    const CART_KEY = 'nv_cart';
    const readStore = (key) => {
        try { const raw = JSON.parse(localStorage.getItem(key) || '[]'); return Array.isArray(raw) ? raw : []; }
        catch { return []; }
    };
    const writeStore = (key, list) => {
        try { localStorage.setItem(key, JSON.stringify(list)); } catch { /* ignore quota */ }
    };
    const syncNavBadges = () => {
        const wishTotal = readStore(WISH_KEY).length;
        const cartTotal = readStore(CART_KEY).reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
        document.querySelectorAll('[data-wish-count]').forEach((el) => {
            el.hidden = wishTotal === 0;
            el.textContent = wishTotal > 0 ? String(wishTotal) : '';
            el.classList.toggle('hidden', wishTotal === 0);
        });
        document.querySelectorAll('[data-cart-count]').forEach((el) => {
            el.hidden = cartTotal === 0;
            el.textContent = cartTotal > 0 ? String(cartTotal) : '';
            el.classList.toggle('hidden', cartTotal === 0);
        });
    };
    const hydrateHeartIcons = () => {
        const saved = new Set(readStore(WISH_KEY).map((i) => i.slug));
        document.querySelectorAll('[data-wish]').forEach((btn) => {
            const on = saved.has(btn.dataset.wish || '');
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('ri-heart-3-line', !on);
                icon.classList.toggle('ri-heart-3-fill', on);
                icon.classList.toggle('text-rose-500', on);
            }
        });
    };
    const extractItemMeta = (btn, slug) => {
        const card = btn.closest('[data-card], article');
        const name = card?.dataset.name || card?.querySelector('h3, h2')?.textContent?.trim() || slug;
        const price = parseFloat(card?.dataset.price || (card?.textContent?.match(/\$([\d,.]+)/)?.[1] || '0').replace(/,/g, '')) || 0;
        const cat = card?.dataset.cat || 'item';
        const href = card?.querySelector('a[href]')?.getAttribute('href') || '#';
        const img = card?.dataset.img || card?.querySelector('img')?.getAttribute('src') || '';
        const cs = card ? getComputedStyle(card) : null;
        const c1 = card?.dataset.c1 || cs?.getPropertyValue('--c1')?.trim() || cs?.getPropertyValue('--accent')?.trim() || '#081F5C';
        const c2 = card?.dataset.c2 || cs?.getPropertyValue('--c2')?.trim() || '#2563FF';
        const sub = card?.dataset.sub || '';
        const label = card?.dataset.label || cat;
        return { slug, name, price, cat, href, img, c1, c2, sub, label };
    };
    const fallbackCatIcon = (cat) => {
        const c = (cat || '').toLowerCase();
        if (c.includes('esim')) return 'ri-sim-card-2-line';
        if (c.includes('gam')) return 'ri-gamepad-line';
        if (c.includes('soft') || c.includes('digital')) return 'ri-apps-2-line';
        if (c.includes('airtime') || c.includes('data')) return 'ri-smartphone-line';
        if (c.includes('bill')) return 'ri-bill-line';
        return 'ri-gift-2-line';
    };
    const escHtml = (s) => String(s || '').replace(/[&<>"]/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ch]));
    const enrichFromCatalog = (item) => {
        const catMap = window.NV_CATALOG || {};
        const ref = item && item.slug ? catMap[item.slug] : null;
        if (!ref) return item;
        return {
            ...ref,
            ...item,
            name: item.name || ref.name,
            img: item.img || ref.img,
            c1: (item.c1 && item.c1 !== '#081F5C') ? item.c1 : ref.c1,
            c2: (item.c2 && item.c2 !== '#2563FF') ? item.c2 : ref.c2,
            sub: item.sub || ref.sub,
            label: (item.label && item.label !== item.cat) ? item.label : ref.label,
            href: (item.href && item.href !== '#') ? item.href : ref.href,
            price: item.price > 0 ? item.price : ref.price,
        };
    };
    const renderBrandTile = (item, sizeCls = 'h-12 w-12 rounded-2xl', imgCls = 'h-7 w-7 object-contain') => {
        const c1 = item.c1 || '#081F5C';
        const c2 = item.c2 || '#2563FF';
        const isFlag = (item.img || '').includes('/flags/');
        const inner = item.img
            ? `<img src="${escHtml(item.img)}" alt="${escHtml(item.name || '')}" class="${isFlag ? 'h-full w-full object-cover' : imgCls}" loading="lazy">`
            : `<i class="${fallbackCatIcon(item.cat)} text-lg text-white"></i>`;
        return `<div class="relative flex shrink-0 items-center justify-center overflow-hidden shadow-sm ${sizeCls}" style="background: linear-gradient(135deg, ${escHtml(c1)} 0%, ${escHtml(c2)} 100%);">${inner}</div>`;
    };
    const addToCart = (item, qty = 1) => {
        const cart = readStore(CART_KEY);
        const existing = cart.find((x) => x.slug === item.slug);
        if (existing) existing.qty = (parseInt(existing.qty, 10) || 1) + qty;
        else cart.push({ ...item, qty });
        writeStore(CART_KEY, cart);
        syncNavBadges();
    };

    syncNavBadges();
    hydrateHeartIcons();

    document.addEventListener('click', (e) => {
        const wishBtn = e.target.closest('[data-wish]');
        if (wishBtn) {
            const slug = wishBtn.dataset.wish || '';
            if (!slug) return;
            const list = readStore(WISH_KEY);
            const idx = list.findIndex((i) => i.slug === slug);
            if (idx >= 0) list.splice(idx, 1);
            else list.push(extractItemMeta(wishBtn, slug));
            writeStore(WISH_KEY, list);
            hydrateHeartIcons();
            syncNavBadges();
            if (typeof window.__renderFavs === 'function') window.__renderFavs();
            return;
        }
        const addBtn = e.target.closest('[data-add-cart]');
        if (addBtn) {
            const slug = addBtn.dataset.addCart || '';
            if (!slug || addBtn.disabled) return;
            addToCart(extractItemMeta(addBtn, slug), 1);
            const orig = addBtn.innerHTML;
            addBtn.innerHTML = '<i class="ri-check-line text-sm leading-none"></i><span>Added</span>';
            setTimeout(() => { addBtn.innerHTML = orig; }, 1200);
        }
    });

    // 6. Pointer-Reactive 3D Tilt, Glare & Chip Reflection on Gift Cards (.gc) & eSIM Cards (.sim)
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.gc[data-card], .sim[data-card]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const r = card.getBoundingClientRect();
                const px = Math.min(Math.max((e.clientX - r.left) / r.width, 0), 1);
                const py = Math.min(Math.max((e.clientY - r.top) / r.height, 0), 1);
                card.style.setProperty('--rx', `${((0.5 - py) * 8).toFixed(2)}deg`);
                card.style.setProperty('--ry', `${((px - 0.5) * 10).toFixed(2)}deg`);
                card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
            });
            card.addEventListener('pointerleave', () => {
                ['--rx', '--ry', '--mx', '--my'].forEach((p) => card.style.removeProperty(p));
            });
        });
    }

    // 7. Travel Section: Flights & Hotels Interactive Booking Widget + Custom Popovers
    const travelStage = document.querySelector('[data-travel-stage]');
    if (travelStage) {
        const dropdowns = Array.from(travelStage.querySelectorAll('[data-tv-dropdown]'));

        const closeAllDropdowns = (except = null) => {
            dropdowns.forEach((dd) => {
                if (dd === except) return;
                const menu = dd.querySelector('[data-tv-menu]');
                const trig = dd.querySelector('[data-tv-trigger]');
                if (menu) menu.hidden = true;
                if (trig) trig.setAttribute('aria-expanded', 'false');
            });
        };

        dropdowns.forEach((dd) => {
            const trig = dd.querySelector('[data-tv-trigger]');
            const menu = dd.querySelector('[data-tv-menu]');
            const search = dd.querySelector('[data-airport-search]');
            if (!trig || !menu) return;

            trig.addEventListener('click', (e) => {
                e.stopPropagation();
                const willOpen = menu.hidden;
                closeAllDropdowns(dd);
                menu.hidden = !willOpen;
                trig.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                if (willOpen && search) {
                    search.value = '';
                    dd.querySelectorAll('[data-airport-opt]').forEach((opt) => { opt.hidden = false; });
                    setTimeout(() => search.focus(), 20);
                }
            });

            if (search) {
                search.addEventListener('input', () => {
                    const q = search.value.trim().toLowerCase();
                    dd.querySelectorAll('[data-airport-opt]').forEach((opt) => {
                        const hay = `${opt.dataset.code} ${opt.dataset.city} ${opt.dataset.country}`.toLowerCase();
                        opt.hidden = q !== '' && !hay.includes(q);
                    });
                });
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-tv-dropdown]')) {
                closeAllDropdowns();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        // Flights / Hotels Tab Switcher
        const tabs = travelStage.querySelectorAll('[data-travel-tab]');
        const panels = travelStage.querySelectorAll('[data-travel-panel]');
        const photos = travelStage.querySelectorAll('[data-travel-photo]');
        const badgeEl = travelStage.querySelector('[data-travel-badge]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                closeAllDropdowns();
                const target = tab.dataset.travelTab;
                tabs.forEach((t) => {
                    const active = t.dataset.travelTab === target;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.classList.toggle('bg-white', active);
                    t.classList.toggle('text-royal', active);
                    t.classList.toggle('shadow-xs', active);
                    t.classList.toggle('text-white/90', !active);
                });
                panels.forEach((p) => {
                    p.hidden = p.dataset.travelPanel !== target;
                });
                photos.forEach((img) => {
                    const show = img.dataset.travelPhoto === target;
                    img.classList.toggle('opacity-100', show);
                    img.classList.toggle('opacity-0', !show);
                });
                if (badgeEl) {
                    badgeEl.innerHTML = target === 'hotels'
                        ? '<i class="ri-shield-check-line text-xs text-brand-orange"></i><span>Free cancellation filters</span>'
                        : '<i class="ri-luggage-cart-line text-xs text-brand-orange"></i><span>Baggage rules up front</span>';
                }
            });
        });

        // Flight Form: Trip Type + Searchable Airport Pickers + Swap + Cabin Picker
        const flightForm = travelStage.querySelector('[data-flight-form]');
        if (flightForm) {
            const returnWrap = flightForm.querySelector('[data-flight-return-wrap]');
            const returnInput = flightForm.querySelector('[name="return"]');
            const multiEl = flightForm.querySelector('[data-multicity]');
            const fromInput = flightForm.querySelector('[data-airport-input="from"]');
            const toInput = flightForm.querySelector('[data-airport-input="to"]');
            const fromCode = flightForm.querySelector('[data-airport-code="from"]');
            const toCode = flightForm.querySelector('[data-airport-code="to"]');
            const fromCity = flightForm.querySelector('[data-airport-name="from"]');
            const toCity = flightForm.querySelector('[data-airport-name="to"]');
            const swapBtn = flightForm.querySelector('[data-flight-swap]');

            const syncTrip = () => {
                const trip = (flightForm.querySelector('[name="trip"]:checked') || {}).value || 'return';
                if (returnWrap && returnInput) {
                    const isReturn = trip === 'return';
                    returnWrap.hidden = !isReturn;
                    returnInput.required = isReturn;
                }
                if (multiEl) multiEl.hidden = trip !== 'multicity';
            };

            flightForm.addEventListener('change', (e) => {
                if (e.target.name === 'trip') syncTrip();
            });

            // Airport selection (From / To)
            flightForm.querySelectorAll('[data-airport-list]').forEach((listEl) => {
                const side = listEl.dataset.airportList;
                listEl.addEventListener('click', (e) => {
                    const btn = e.target.closest('[data-airport-opt]');
                    if (!btn) return;
                    const { code, city } = btn.dataset;
                    if (side === 'from') {
                        if (fromInput) fromInput.value = code;
                        if (fromCode) fromCode.textContent = code;
                        if (fromCity) fromCity.textContent = city;
                    } else {
                        if (toInput) toInput.value = code;
                        if (toCode) toCode.textContent = code;
                        if (toCity) toCity.textContent = city;
                    }
                    closeAllDropdowns();
                });
            });

            // Swap From <-> To
            swapBtn?.addEventListener('click', () => {
                if (!fromInput || !toInput || !fromCode || !toCode || !fromCity || !toCity) return;
                const tmpVal = fromInput.value;
                const tmpCity = fromCity.textContent;
                fromInput.value = toInput.value;
                fromCode.textContent = toInput.value;
                fromCity.textContent = toCity.textContent;
                toInput.value = tmpVal;
                toCode.textContent = tmpVal;
                toCity.textContent = tmpCity;
            });

            // Cabin Class selection
            const cabinInput = flightForm.querySelector('[data-cabin-input]');
            const cabinLabel = flightForm.querySelector('[data-cabin-label]');
            const cabinOpts = flightForm.querySelectorAll('[data-cabin-opt]');
            cabinOpts.forEach((opt) => {
                opt.addEventListener('click', () => {
                    const val = opt.dataset.cabinOpt;
                    const lbl = opt.dataset.label;
                    if (cabinInput) cabinInput.value = val;
                    if (cabinLabel) cabinLabel.textContent = lbl;
                    cabinOpts.forEach((o) => {
                        const on = o === opt;
                        o.classList.toggle('bg-royal/[0.06]', on);
                        o.classList.toggle('font-semibold', on);
                        o.classList.toggle('text-royal', on);
                        o.classList.toggle('text-dark', !on);
                        o.querySelector('[data-check]')?.classList.toggle('opacity-0', !on);
                    });
                    closeAllDropdowns();
                });
            });

            syncTrip();
        }

        // Hotel Form: Custom City Picker + Rooms/Guests Stepper + Nights Counter
        const cityInput = travelStage.querySelector('[data-city-input]');
        const cityLabel = travelStage.querySelector('[data-city-label]');
        const cityOpts = travelStage.querySelectorAll('[data-city-opt]');
        cityOpts.forEach((opt) => {
            opt.addEventListener('click', () => {
                const val = opt.dataset.cityOpt;
                if (cityInput) cityInput.value = val;
                if (cityLabel) cityLabel.textContent = val;
                cityOpts.forEach((o) => {
                    const on = o === opt;
                    o.classList.toggle('bg-royal/[0.06]', on);
                    o.classList.toggle('font-semibold', on);
                    o.classList.toggle('text-royal', on);
                    o.classList.toggle('text-dark', !on);
                    o.querySelector('[data-check]')?.classList.toggle('opacity-0', !on);
                });
                closeAllDropdowns();
            });
        });

        const roomsInput = travelStage.querySelector('[data-rooms-input]');
        const guestsInput = travelStage.querySelector('[data-guests-input]');
        const roomsVal = travelStage.querySelector('[data-rooms-val]');
        const guestsVal = travelStage.querySelector('[data-guests-val]');
        const rgSummary = travelStage.querySelector('[data-rg-summary]');

        const syncRg = () => {
            const r = parseInt(roomsInput?.value || '1', 10);
            const g = parseInt(guestsInput?.value || '2', 10);
            if (roomsVal) roomsVal.textContent = String(r);
            if (guestsVal) guestsVal.textContent = String(g);
            if (rgSummary) rgSummary.textContent = `${r} ${r === 1 ? 'room' : 'rooms'} · ${g} ${g === 1 ? 'guest' : 'guests'}`;
        };

        travelStage.querySelectorAll('[data-step-target]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const target = btn.dataset.stepTarget;
                const delta = parseInt(btn.dataset.step || '0', 10);
                if (target === 'rooms' && roomsInput) {
                    const next = Math.min(5, Math.max(1, parseInt(roomsInput.value, 10) + delta));
                    roomsInput.value = String(next);
                } else if (target === 'guests' && guestsInput) {
                    const next = Math.min(10, Math.max(1, parseInt(guestsInput.value, 10) + delta));
                    guestsInput.value = String(next);
                }
                syncRg();
            });
        });

        const checkinInput = travelStage.querySelector('[name="checkin"]');
        const checkoutInput = travelStage.querySelector('[name="checkout"]');
        const nightsEl = travelStage.querySelector('[data-hotel-nights]');
        const syncNights = () => {
            if (!checkinInput || !checkoutInput || !nightsEl) return;
            const d1 = new Date(checkinInput.value);
            const d2 = new Date(checkoutInput.value);
            const diff = Math.round((d2 - d1) / 86400000);
            nightsEl.textContent = diff > 0 ? `${diff} ${diff === 1 ? 'night' : 'nights'}` : 'Select dates';
        };
        checkinInput?.addEventListener('change', syncNights);
        checkoutInput?.addEventListener('change', syncNights);
        syncRg();
        syncNights();
    }

    // 8. Real Situations / Moments: Expanding Horizontal Accordion + Auto-Cycle
    const momentsRoot = document.querySelector('[data-moments-accordion]');
    if (momentsRoot) {
        const cards = Array.from(momentsRoot.querySelectorAll('[data-moment-card]'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeIdx = 0;
        let timer = null;
        let paused = false;

        const activate = (idx, animateBar = true) => {
            activeIdx = idx;
            cards.forEach((card, i) => {
                const on = i === idx;
                card.classList.toggle('is-active', on);
                card.classList.remove('is-playing');
                if (on && animateBar && !reduceMotion && !paused) {
                    void card.offsetWidth;
                    card.classList.add('is-playing');
                }
            });
        };

        const startCycle = () => {
            if (reduceMotion || paused) return;
            clearInterval(timer);
            activate(activeIdx, true);
            timer = setInterval(() => {
                activate((activeIdx + 1) % cards.length, true);
            }, 5500);
        };

        const stopCycle = () => {
            clearInterval(timer);
            timer = null;
            cards.forEach((c) => c.classList.remove('is-playing'));
        };

        cards.forEach((card, idx) => {
            card.addEventListener('mouseenter', () => {
                if (window.innerWidth >= 1024) {
                    paused = true;
                    stopCycle();
                    activate(idx, false);
                }
            });
            card.addEventListener('click', (e) => {
                if (e.target.closest('a')) return;
                paused = true;
                stopCycle();
                activate(idx, false);
            });
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    paused = true;
                    stopCycle();
                    activate(idx, false);
                }
            });
        });

        momentsRoot.addEventListener('mouseleave', () => {
            if (window.innerWidth >= 1024) {
                paused = false;
                startCycle();
            }
        });

        startCycle();
    }

    // 9. Why Choose NESVRA: Live Animated & Reactive Framer Bento Widgets
    const reduceMotionGlobal = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 9a. Interactive Dotted World Map (Auto-cycling pins + hover/click snap)
    const bentoMap = document.querySelector('[data-bento-map]');
    if (bentoMap) {
        const pins = Array.from(bentoMap.querySelectorAll('[data-map-pin]'));
        const tip = bentoMap.querySelector('[data-map-tooltip]');
        const cityEl = bentoMap.querySelector('[data-map-city]');
        const detailEl = bentoMap.querySelector('[data-map-detail]');
        let pinIdx = 0;
        let mapPaused = false;

        const selectPin = (idx) => {
            pinIdx = idx;
            pins.forEach((p, i) => {
                const on = i === idx;
                const dot = p.querySelector('[data-pin-dot]');
                const rip = p.querySelector('[data-pin-ripple]');
                if (dot) {
                    dot.setAttribute('fill', on ? '#081F5C' : '#FFFFFF');
                    dot.setAttribute('r', on ? '9' : '7');
                }
                if (rip) rip.classList.toggle('hidden', !on);
            });
            const active = pins[idx];
            if (active && tip) {
                const xp = Math.min(84, Math.max(16, parseFloat(active.dataset.xp || '50')));
                const yp = parseFloat(active.dataset.yp || '50');
                tip.style.left = `${xp}%`;
                tip.style.top = `${yp}%`;
                if (cityEl) cityEl.textContent = active.dataset.city || '';
                if (detailEl) detailEl.textContent = active.dataset.detail || '';
            }
        };

        pins.forEach((p, i) => {
            p.addEventListener('mouseenter', () => { mapPaused = true; selectPin(i); });
            p.addEventListener('click', () => { mapPaused = true; selectPin(i); });
        });
        bentoMap.addEventListener('mouseleave', () => { mapPaused = false; });

        if (!reduceMotionGlobal && pins.length) {
            setInterval(() => {
                if (!mapPaused) selectPin((pinIdx + 1) % pins.length);
            }, 2800);
        }
    }

    // 9b. Interactive Upfront Checkout Pricing Breakdown ("No surprises")
    const bentoPricing = document.querySelector('[data-bento-pricing]');
    if (bentoPricing) {
        const tabs = Array.from(bentoPricing.querySelectorAll('[data-price-tab]'));
        const cardEl = bentoPricing.querySelector('[data-price-card]');
        const iconEl = bentoPricing.querySelector('[data-price-icon]');
        const nameEl = bentoPricing.querySelector('[data-price-name]');
        const regionEl = bentoPricing.querySelector('[data-price-region]');
        const subEl = bentoPricing.querySelector('[data-price-sub]');
        const feeEl = bentoPricing.querySelector('[data-price-fee]');
        const totalEl = bentoPricing.querySelector('[data-price-total]');
        let pIdx = 0;
        let pricingPaused = false;

        const selectPricing = (idx) => {
            pIdx = idx;
            tabs.forEach((t, i) => {
                const on = i === idx;
                t.className = `cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-semibold transition-all duration-300 ${on ? 'bg-white text-royal shadow-xs' : 'text-soft hover:text-dark'}`;
            });
            const active = tabs[idx];
            if (!active) return;
            if (cardEl) cardEl.classList.add('opacity-75', 'scale-[0.99]');
            setTimeout(() => {
                if (iconEl) iconEl.className = `${active.dataset.icon || 'ri-sim-card-2-fill'} text-base leading-none`;
                if (nameEl) nameEl.textContent = active.dataset.name || '';
                if (regionEl) regionEl.textContent = active.dataset.region || '';
                if (subEl) subEl.textContent = active.dataset.price || '';
                if (feeEl) feeEl.textContent = active.dataset.fee || '$0.00';
                if (totalEl) totalEl.textContent = active.dataset.total || '';
                if (cardEl) cardEl.classList.remove('opacity-75', 'scale-[0.99]');
            }, 110);
        };

        tabs.forEach((t, i) => {
            t.addEventListener('mouseenter', () => { pricingPaused = true; selectPricing(i); });
            t.addEventListener('click', () => { pricingPaused = true; selectPricing(i); });
        });
        bentoPricing.addEventListener('mouseleave', () => { pricingPaused = false; });

        if (!reduceMotionGlobal && tabs.length) {
            setInterval(() => {
                if (!pricingPaused) selectPricing((pIdx + 1) % tabs.length);
            }, 3000);
        }
    }

    // 9c. Live Cycling 3-Card Delivery Feed Stack
    const bentoStack = document.querySelector('[data-bento-stack]');
    if (bentoStack) {
        const txCards = Array.from(bentoStack.querySelectorAll('[data-tx-card]'));
        let stackPaused = false;

        const applyStackOrder = () => {
            txCards.forEach((card) => {
                const isFront = card.dataset.pos === '2';
                const badge = card.querySelector('[data-tx-badge]');
                const time = card.querySelector('[data-tx-time]');
                if (badge) {
                    badge.className = `flex h-10 w-10 shrink-0 items-center justify-center rounded-xl transition-colors duration-500 ${isFront ? 'bg-royal text-white' : 'bg-[#DCE6F9] text-royal/70'}`;
                }
                if (time) {
                    time.className = `shrink-0 text-xs font-bold transition-colors duration-500 ${isFront ? 'text-brand-orange' : 'text-slate-400'}`;
                }
            });
        };

        const stepStack = () => {
            txCards.forEach((card) => {
                const next = (parseInt(card.dataset.pos || '0', 10) + 1) % 3;
                card.dataset.pos = String(next);
            });
            applyStackOrder();
        };

        txCards.forEach((card) => {
            card.addEventListener('click', () => {
                while (card.dataset.pos !== '2') stepStack();
            });
        });
        bentoStack.addEventListener('mouseenter', () => { stackPaused = true; });
        bentoStack.addEventListener('mouseleave', () => { stackPaused = false; });

        if (!reduceMotionGlobal && txCards.length === 3) {
            setInterval(() => {
                if (!stackPaused) stepStack();
            }, 2500);
        }
    }

    // 9d. Interactive Unified Account Vault ("Everything in one place")
    const bentoVault = document.querySelector('[data-bento-vault]');
    if (bentoVault) {
        const vTabs = Array.from(bentoVault.querySelectorAll('[data-vault-tab]'));
        const vPanels = Array.from(bentoVault.querySelectorAll('[data-vault-panel]'));
        let vIdx = 0;
        let vaultPaused = false;

        const selectVault = (idx) => {
            vIdx = idx;
            vTabs.forEach((t, i) => {
                const on = i === idx;
                t.className = `flex cursor-pointer flex-col items-center justify-center gap-1 rounded-xl py-2 text-[11px] font-semibold transition-all duration-300 ${on ? 'bg-white text-royal shadow-2xs' : 'text-soft hover:text-dark'}`;
            });
            vPanels.forEach((p, i) => {
                p.classList.toggle('hidden', i !== idx);
                p.classList.toggle('block', i === idx);
            });
        };

        vTabs.forEach((t, i) => {
            t.addEventListener('mouseenter', () => { vaultPaused = true; selectVault(i); });
            t.addEventListener('click', () => { vaultPaused = true; selectVault(i); });
        });
        bentoVault.addEventListener('mouseleave', () => { vaultPaused = false; });

        if (!reduceMotionGlobal && vTabs.length) {
            setInterval(() => {
                if (!vaultPaused) selectVault((vIdx + 1) % vTabs.length);
            }, 2800);
        }
    }

    // 9e. Security Radar Shield + Interactive Orbiting Pills
    const bentoSec = document.querySelector('[data-bento-security]');
    if (bentoSec) {
        const statusEl = bentoSec.querySelector('[data-sec-status]');
        const iconEl = bentoSec.querySelector('[data-sec-icon]');
        const shieldEl = bentoSec.querySelector('[data-sec-shield]');

        bentoSec.querySelectorAll('[data-sec-pill]').forEach((pill) => {
            const activatePill = () => {
                if (statusEl) statusEl.textContent = pill.dataset.secPill || '';
                if (iconEl && pill.dataset.icon) {
                    iconEl.className = `${pill.dataset.icon} absolute text-2xl text-white transition-transform duration-300 scale-110`;
                }
                if (shieldEl) shieldEl.classList.add('scale-105');
            };
            pill.addEventListener('mouseenter', activatePill);
            pill.addEventListener('click', activatePill);
        });

        bentoSec.addEventListener('mouseleave', () => {
            if (statusEl) statusEl.textContent = 'Protected before money moves';
            if (iconEl) iconEl.className = 'ri-lock-fill absolute text-2xl text-white transition-transform duration-300';
            if (shieldEl) shieldEl.classList.remove('scale-105');
        });
    }

    // 9f. Rihana Interactive Live Typing Chat Simulator
    const bentoChat = document.querySelector('[data-bento-chat]');
    if (bentoChat) {
        const prompts = Array.from(bentoChat.querySelectorAll('[data-chat-prompt]'));
        const qEl = bentoChat.querySelector('[data-chat-q]');
        const aEl = bentoChat.querySelector('[data-chat-a]');
        const aWrap = bentoChat.querySelector('[data-chat-a-wrap]');
        const typingEl = bentoChat.querySelector('[data-chat-typing]');
        let chatTimer = null;

        prompts.forEach((btn) => {
            btn.addEventListener('click', () => {
                clearTimeout(chatTimer);
                prompts.forEach((b) => {
                    const on = b === btn;
                    b.className = on
                        ? 'cursor-pointer rounded-full border border-royal bg-royal px-4 py-2 text-xs font-semibold text-white transition'
                        : 'cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-dark transition hover:border-royal/40';
                });

                if (qEl) qEl.textContent = btn.dataset.chatPrompt || '';
                if (aWrap) { aWrap.classList.add('hidden'); aWrap.classList.remove('flex'); }
                if (typingEl) { typingEl.classList.remove('hidden'); typingEl.classList.add('flex'); }

                chatTimer = setTimeout(() => {
                    if (typingEl) { typingEl.classList.add('hidden'); typingEl.classList.remove('flex'); }
                    if (aEl) aEl.textContent = btn.dataset.chatReply || '';
                    if (aWrap) { aWrap.classList.remove('hidden'); aWrap.classList.add('flex'); }
                }, reduceMotionGlobal ? 0 : 520);
            });
        });
    }

    // 10. For Developers: Interactive API Code Workbench (Scenarios, Languages, Copy & Live Send)
    const devPlayground = document.querySelector('[data-dev-playground]');
    if (devPlayground) {
        const scenarios = {
            order: {
                method: 'POST',
                methodClass: 'bg-emerald-500/15 text-emerald-300 ring-emerald-400/25',
                path: '/v1/orders',
                status: '201 Created',
                ms: '118 ms',
                code: {
                    curl: `<span class="text-brand-orange">curl</span> $NESVRA_API/v1/orders \\
  -H <span class="text-emerald-300">"Authorization: Bearer $NESVRA_KEY"</span> \\
  -H <span class="text-emerald-300">"Idempotency-Key: 7d1c-49a2-9b0e"</span> \\
  -H <span class="text-emerald-300">"Content-Type: application/json"</span> \\
  -d <span class="text-sky-300">'{
    "product": "europe-10gb-30-days",
    "quantity": 1,
    "recipient": { "email": "ada@example.com" }
  }'</span>`,
                    node: `<span class="text-purple-300">const</span> res = <span class="text-purple-300">await</span> <span class="text-sky-300">fetch</span>(<span class="text-emerald-300">\`\${process.env.NESVRA_API}/v1/orders\`</span>, {
  method: <span class="text-emerald-300">"POST"</span>,
  headers: {
    Authorization: <span class="text-emerald-300">\`Bearer \${process.env.NESVRA_KEY}\`</span>,
    <span class="text-emerald-300">"Idempotency-Key"</span>: <span class="text-emerald-300">"7d1c-49a2-9b0e"</span>
  },
  body: JSON.<span class="text-sky-300">stringify</span>({
    product: <span class="text-emerald-300">"europe-10gb-30-days"</span>,
    quantity: <span class="text-brand-orange">1</span>,
    recipient: { email: <span class="text-emerald-300">"ada@example.com"</span> }
  })
});`,
                    php: `<span class="text-sky-300">$ch</span> = <span class="text-brand-orange">curl_init</span>(<span class="text-emerald-300">"$nesvraApi/v1/orders"</span>);
<span class="text-brand-orange">curl_setopt_array</span>(<span class="text-sky-300">$ch</span>, [
  CURLOPT_POST =&gt; <span class="text-purple-300">true</span>,
  CURLOPT_HTTPHEADER =&gt; [
    <span class="text-emerald-300">"Authorization: Bearer $nesvraKey"</span>,
    <span class="text-emerald-300">"Idempotency-Key: 7d1c-49a2-9b0e"</span>,
  ],
  CURLOPT_POSTFIELDS =&gt; <span class="text-brand-orange">json_encode</span>([
    <span class="text-emerald-300">"product"</span> =&gt; <span class="text-emerald-300">"europe-10gb-30-days"</span>,
    <span class="text-emerald-300">"quantity"</span> =&gt; <span class="text-brand-orange">1</span>,
    <span class="text-emerald-300">"recipient"</span> =&gt; [<span class="text-emerald-300">"email"</span> =&gt; <span class="text-emerald-300">"ada@example.com"</span>],
  ]),
]);`
                },
                response: `<span class="text-slate-500"># 201 Created</span>
{
  <span class="text-sky-300">"reference"</span>: <span class="text-emerald-300">"ORD-7Q2K9A"</span>,
  <span class="text-sky-300">"status"</span>: <span class="text-brand-orange">"pending"</span>,
  <span class="text-sky-300">"product"</span>: <span class="text-emerald-300">"europe-10gb-30-days"</span>,
  <span class="text-sky-300">"idempotent"</span>: <span class="text-purple-300">true</span>,
  <span class="text-sky-300">"delivery"</span>: {
    <span class="text-sky-300">"channel"</span>: <span class="text-emerald-300">"email"</span>,
    <span class="text-sky-300">"webhook"</span>: <span class="text-emerald-300">"queued"</span>
  }
}`
            },
            catalogue: {
                method: 'GET',
                methodClass: 'bg-sky-500/15 text-sky-300 ring-sky-400/25',
                path: '/v1/catalogue/products?category=gift-cards',
                status: '200 OK',
                ms: '64 ms',
                code: {
                    curl: `<span class="text-brand-orange">curl</span> <span class="text-emerald-300">"$NESVRA_API/v1/catalogue/products?category=gift-cards&amp;country=US"</span> \\
  -H <span class="text-emerald-300">"Authorization: Bearer $NESVRA_KEY"</span> \\
  -H <span class="text-emerald-300">"Accept: application/json"</span>`,
                    node: `<span class="text-purple-300">const</span> res = <span class="text-purple-300">await</span> <span class="text-sky-300">fetch</span>(
  <span class="text-emerald-300">\`\${process.env.NESVRA_API}/v1/catalogue/products?category=gift-cards&amp;country=US\`</span>,
  { headers: { Authorization: <span class="text-emerald-300">\`Bearer \${process.env.NESVRA_KEY}\`</span> } }
);
<span class="text-purple-300">const</span> { data } = <span class="text-purple-300">await</span> res.<span class="text-sky-300">json</span>();`,
                    php: `<span class="text-sky-300">$url</span> = <span class="text-emerald-300">"$nesvraApi/v1/catalogue/products?category=gift-cards&amp;country=US"</span>;
<span class="text-sky-300">$ch</span>  = <span class="text-brand-orange">curl_init</span>(<span class="text-sky-300">$url</span>);
<span class="text-brand-orange">curl_setopt</span>(<span class="text-sky-300">$ch</span>, CURLOPT_HTTPHEADER, [
  <span class="text-emerald-300">"Authorization: Bearer $nesvraKey"</span>,
]);`
                },
                response: `<span class="text-slate-500"># 200 OK</span>
{
  <span class="text-sky-300">"currency"</span>: <span class="text-emerald-300">"USD"</span>,
  <span class="text-sky-300">"data"</span>: [
    {
      <span class="text-sky-300">"slug"</span>: <span class="text-emerald-300">"amazon-gift-card-us"</span>,
      <span class="text-sky-300">"region"</span>: <span class="text-emerald-300">"US"</span>,
      <span class="text-sky-300">"wholesale_discount_pct"</span>: <span class="text-brand-orange">6.5</span>
    }
  ]
}`
            },
            webhook: {
                method: 'POST',
                methodClass: 'bg-brand-orange/15 text-brand-orange ring-brand-orange/30',
                path: '/webhooks/nesvra (signed)',
                status: '200 Verified',
                ms: '32 ms',
                code: {
                    curl: `<span class="text-slate-500"># Incoming signed webhook header</span>
X-Nesvra-Signature: <span class="text-emerald-300">t=1734349200,v1=9f8c2b7e41a0...</span>

<span class="text-brand-orange">openssl</span> dgst -sha256 -hmac <span class="text-emerald-300">"$WEBHOOK_SECRET"</span> \\
  payload.json`,
                    node: `<span class="text-purple-300">const</span> sig = req.headers[<span class="text-emerald-300">"x-nesvra-signature"</span>];
<span class="text-purple-300">const</span> expected = crypto
  .<span class="text-sky-300">createHmac</span>(<span class="text-emerald-300">"sha256"</span>, process.env.WEBHOOK_SECRET)
  .<span class="text-sky-300">update</span>(rawBody)
  .<span class="text-sky-300">digest</span>(<span class="text-emerald-300">"hex"</span>);`,
                    php: `<span class="text-sky-300">$sig</span> = <span class="text-sky-300">$_SERVER</span>[<span class="text-emerald-300">"HTTP_X_NESVRA_SIGNATURE"</span>] ?? <span class="text-emerald-300">""</span>;
<span class="text-sky-300">$mac</span> = <span class="text-brand-orange">hash_hmac</span>(<span class="text-emerald-300">"sha256"</span>, <span class="text-sky-300">$rawBody</span>, <span class="text-sky-300">$webhookSecret</span>);
<span class="text-purple-300">if</span> (!<span class="text-brand-orange">hash_equals</span>(<span class="text-sky-300">$mac</span>, <span class="text-sky-300">$sig</span>)) <span class="text-brand-orange">http_response_code</span>(<span class="text-brand-orange">401</span>);`
                },
                response: `<span class="text-slate-500"># Event: order.fulfilled</span>
{
  <span class="text-sky-300">"event"</span>: <span class="text-emerald-300">"order.fulfilled"</span>,
  <span class="text-sky-300">"reference"</span>: <span class="text-emerald-300">"ORD-7Q2K9A"</span>,
  <span class="text-sky-300">"status"</span>: <span class="text-emerald-300">"completed"</span>,
  <span class="text-sky-300">"esim"</span>: { <span class="text-sky-300">"qr_ready"</span>: <span class="text-purple-300">true</span> }
}`
            }
        };

        let activeScenario = 'order';
        let activeLang = 'curl';

        const methodEl = devPlayground.querySelector('[data-dev-method]');
        const pathEl = devPlayground.querySelector('[data-dev-path]');
        const reqCodeEl = devPlayground.querySelector('[data-dev-req]');
        const resCodeEl = devPlayground.querySelector('[data-dev-res]');
        const statusEl = devPlayground.querySelector('[data-dev-status]');
        const msEl = devPlayground.querySelector('[data-dev-ms]');
        const scenarioBtns = Array.from(devPlayground.querySelectorAll('[data-dev-scenario]'));
        const langBtns = Array.from(devPlayground.querySelectorAll('[data-dev-lang]'));
        const copyBtn = devPlayground.querySelector('[data-dev-copy]');
        const runBtn = devPlayground.querySelector('[data-dev-run]');

        const renderWorkbench = () => {
            const sc = scenarios[activeScenario];
            if (!sc) return;
            if (methodEl) {
                methodEl.textContent = sc.method;
                methodEl.className = `rounded-md px-2 py-0.5 font-mono text-[10px] font-bold ring-1 ${sc.methodClass}`;
            }
            if (pathEl) pathEl.textContent = sc.path;
            if (reqCodeEl) reqCodeEl.innerHTML = sc.code[activeLang] || sc.code.curl;
            if (resCodeEl) resCodeEl.innerHTML = sc.response;
            if (statusEl) statusEl.textContent = sc.status;
            if (msEl) msEl.textContent = sc.ms;

            scenarioBtns.forEach((btn) => {
                const on = btn.dataset.devScenario === activeScenario;
                btn.className = on
                    ? 'cursor-pointer rounded-full bg-white/14 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/20 transition'
                    : 'cursor-pointer rounded-full px-3 py-1 text-xs font-medium text-slate-400 transition hover:bg-white/[0.06] hover:text-slate-200';
            });

            langBtns.forEach((btn) => {
                const on = btn.dataset.devLang === activeLang;
                btn.className = on
                    ? 'cursor-pointer rounded-lg bg-white/12 px-2.5 py-1 font-mono text-[11px] font-semibold text-white transition'
                    : 'cursor-pointer rounded-lg px-2.5 py-1 font-mono text-[11px] font-medium text-slate-400 transition hover:text-white';
            });
        };

        scenarioBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeScenario = btn.dataset.devScenario || 'order';
                renderWorkbench();
            });
        });

        langBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeLang = btn.dataset.devLang || 'curl';
                renderWorkbench();
            });
        });

        copyBtn?.addEventListener('click', () => {
            const text = reqCodeEl?.innerText || '';
            navigator.clipboard?.writeText(text).catch(() => {});
            const label = copyBtn.querySelector('[data-copy-label]');
            if (label) {
                const prev = label.textContent;
                label.textContent = 'Copied';
                setTimeout(() => { label.textContent = prev; }, 1600);
            }
        });

        runBtn?.addEventListener('click', () => {
            if (!resCodeEl) return;
            resCodeEl.classList.add('opacity-40', 'scale-[0.99]');
            if (statusEl) statusEl.textContent = 'Sending...';
            setTimeout(() => {
                const sc = scenarios[activeScenario];
                resCodeEl.classList.remove('opacity-40', 'scale-[0.99]');
                if (statusEl && sc) statusEl.textContent = sc.status;
                if (msEl) msEl.textContent = `${Math.floor(78 + Math.random() * 65)} ms`;
            }, 280);
        });
    }

    // 11. Unified Morphing Glassmorphic Navbar (Scroll Width Contraction, Hover Expansion & Logged-In State)
    const announceBar = document.getElementById('nv-announce-bar');
    const siteHeader = document.querySelector('[data-site-header]');
    const syncCampaignOffset = () => {
        if (!siteHeader) return;
        if (!announceBar || announceBar.hidden) {
            siteHeader.style.top = '0px';
            return;
        }
        const h = announceBar.offsetHeight || 0;
        const offset = Math.max(0, h - window.scrollY);
        siteHeader.style.top = `${offset}px`;
    };

    if (announceBar) {
        let dismissed = false;
        let customCfg = null;
        const DISMISS_KEY = 'nv_dismiss_campaign_v1';
        try {
            dismissed = !!localStorage.getItem(DISMISS_KEY);
            customCfg = JSON.parse(localStorage.getItem('nv_cfg_announcement') || 'null');
        } catch (e) {}

        const now = Date.now();
        const def = {
            text: 'Going away? Install a travel eSIM before you fly and land connected in 190+ countries.',
            link: 'esim',
            label: 'Shop eSIM plans',
            active: true,
        };
        let cfg = def;
        if (customCfg && customCfg.text) {
            const active = customCfg.active !== false
                && (!customCfg.start || Date.parse(customCfg.start) <= now)
                && (!customCfg.end || Date.parse(customCfg.end) >= now);
            cfg = { ...def, ...customCfg, active };
        }

        if (!cfg.active || dismissed) {
            announceBar.hidden = true;
            announceBar.classList.add('hidden');
            announceBar.classList.remove('block');
            syncCampaignOffset();
        } else {
            const txtEl = announceBar.querySelector('[data-announce-text]');
            const lnkEl = announceBar.querySelector('[data-announce-link]');
            if (txtEl) txtEl.textContent = cfg.text;
            if (lnkEl) {
                if (cfg.link) {
                    lnkEl.href = String(cfg.link).replace(/^\//, '').replace(/\.php$/i, '');
                    const span = lnkEl.querySelector('span');
                    if (span) span.textContent = cfg.label || 'Learn more';
                    else lnkEl.textContent = cfg.label || 'Learn more';
                    lnkEl.hidden = false;
                } else {
                    lnkEl.hidden = true;
                }
            }
            announceBar.hidden = false;
            announceBar.classList.remove('hidden');
            announceBar.classList.add('block');
            syncCampaignOffset();
            window.addEventListener('scroll', syncCampaignOffset, { passive: true });
            window.addEventListener('resize', syncCampaignOffset, { passive: true });
        }

        announceBar.querySelector('[data-dismiss-announce]')?.addEventListener('click', () => {
            announceBar.hidden = true;
            announceBar.classList.add('hidden');
            announceBar.classList.remove('block');
            syncCampaignOffset();
            try { localStorage.setItem(DISMISS_KEY, '1'); } catch (e) {}
        });
    }
    const navShell = document.querySelector('[data-nav-shell]');
    if (siteHeader && navShell) {
        const backdrop = document.querySelector('[data-nav-backdrop]');
        const triggers = Array.from(navShell.querySelectorAll('[data-nav-trigger]'));
        const panels = Array.from(navShell.querySelectorAll('[data-nav-panel]'));
        const mobileBtn = navShell.querySelector('[data-nav-mobile-toggle]');
        const mobileIcon = navShell.querySelector('[data-nav-mobile-icon]');
        const searchInput = navShell.querySelector('[data-nav-search-input]');
        const signinEl = navShell.querySelector('[data-nav-signin]');
        const avatarEl = navShell.querySelector('[data-nav-avatar]');
        const userNameEl = navShell.querySelector('[data-nav-user-name]');
        const userEmailEl = navShell.querySelector('[data-nav-user-email]');
        const signoutBtn = navShell.querySelector('[data-nav-signout]');
        const localeLabelEl = navShell.querySelector('[data-nav-locale-label]');
        const countrySel = navShell.querySelector('[data-nav-country]');
        const currencySel = navShell.querySelector('[data-nav-currency]');
        const saveLocaleBtn = navShell.querySelector('[data-nav-save-locale]');

        let activeKey = null;
        let closeTimer = null;

        // 11a. Smooth Width Contraction on Scroll
        const syncNavScroll = () => {
            const scrolled = window.scrollY > 28;
            siteHeader.classList.toggle('is-scrolled', scrolled);
            siteHeader.classList.toggle('sm:pt-2.5', scrolled);
            siteHeader.classList.toggle('sm:pt-4', !scrolled);
        };
        window.addEventListener('scroll', syncNavScroll, { passive: true });
        syncNavScroll();

        // 11b. Sync Logged-In State from core's sessionStorage.nv_session (or ?logged_in=1)
        const syncAuthState = () => {
            let sess = null;
            try {
                sess = JSON.parse(sessionStorage.getItem('nv_session') || 'null');
            } catch (_) {
                sess = null;
            }
            const urlPreview = new URLSearchParams(window.location.search).get('logged_in') === '1';
            const loggedIn = Boolean((sess && sess.email) || urlPreview);

            if (signinEl) {
                signinEl.classList.toggle('hidden', loggedIn);
                signinEl.classList.toggle('inline-flex', !loggedIn);
            }
            if (avatarEl) {
                avatarEl.classList.toggle('hidden', !loggedIn);
                avatarEl.classList.toggle('inline-flex', loggedIn);
            }
            if (sess && sess.email) {
                if (userNameEl) userNameEl.textContent = sess.name || sess.email.split('@')[0];
                if (userEmailEl) userEmailEl.textContent = `${sess.email} · Verified account`;
            }
        };
        syncAuthState();

        // 11c. Zero-Stagger Downward Panel Open / Switch / Close
        const openPanel = (key, focusSearch = false) => {
            clearTimeout(closeTimer);
            if (!key) return;

            const isSwitching = activeKey && activeKey !== key;
            activeKey = key;
            navShell.classList.add('is-open');
            if (backdrop) backdrop.classList.replace('opacity-0', 'opacity-100');

            triggers.forEach((btn) => {
                const on = btn.dataset.navTrigger === key;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-expanded', on ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                const on = panel.dataset.navPanel === key;
                panel.classList.toggle('hidden', !on);
                panel.classList.remove('nav-panel-enter');
                if (on && isSwitching) {
                    void panel.offsetWidth;
                    panel.classList.add('nav-panel-enter');
                }
            });

            if (mobileBtn && mobileIcon) {
                const mobOn = key === 'mobile';
                mobileBtn.setAttribute('aria-expanded', mobOn ? 'true' : 'false');
                mobileIcon.className = mobOn ? 'ri-close-line text-lg leading-none' : 'ri-menu-3-line text-lg leading-none';
            }

            if (key === 'search' && focusSearch && searchInput) {
                setTimeout(() => searchInput.focus(), 140);
            }
        };

        const closeNav = () => {
            clearTimeout(closeTimer);
            activeKey = null;
            navShell.classList.remove('is-open');
            if (backdrop) backdrop.classList.replace('opacity-100', 'opacity-0');

            triggers.forEach((btn) => {
                btn.classList.remove('is-active');
                btn.setAttribute('aria-expanded', 'false');
            });

            if (mobileBtn && mobileIcon) {
                mobileBtn.setAttribute('aria-expanded', 'false');
                mobileIcon.className = 'ri-menu-3-line text-lg leading-none';
            }
        };

        const scheduleClose = () => {
            clearTimeout(closeTimer);
            closeTimer = setTimeout(() => {
                if (activeKey !== 'mobile') closeNav();
            }, 110);
        };

        // Desktop Hover + Click Triggers
        triggers.forEach((btn) => {
            const key = btn.dataset.navTrigger;
            btn.addEventListener('mouseenter', () => {
                if (window.innerWidth >= 1024) {
                    openPanel(key, false);
                }
            });
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (activeKey === key) {
                    closeNav();
                } else {
                    openPanel(key, key === 'search');
                }
            });
        });

        // Keep Open While Pointer Moves Inside the Unified Glass Shell
        navShell.addEventListener('mouseenter', () => clearTimeout(closeTimer));
        navShell.addEventListener('mouseleave', () => {
            if (window.innerWidth >= 1024) scheduleClose();
        });

        // Mobile Drawer Toggle
        mobileBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (activeKey === 'mobile') {
                closeNav();
            } else {
                openPanel('mobile');
            }
        });

        // Close on Link Click, Outside Click, or Escape
        navShell.querySelectorAll('[data-nav-close-link]').forEach((lnk) => {
            lnk.addEventListener('click', () => closeNav());
        });

        document.addEventListener('click', (e) => {
            if (activeKey && !navShell.contains(e.target)) closeNav();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && activeKey) closeNav();
        });

        // Locale Preferences Save (syncs nv_country & nv_currency cookies across landing + dashboards)
        const localeFlagEl = navShell.querySelector('[data-nav-locale-flag]');
        const flagOpts = Array.from(navShell.querySelectorAll('[data-nav-flag-opt]'));
        const COUNTRY_CUR_MAP = {
            GLOBAL: 'USD', NG: 'NGN', GH: 'GHS', KE: 'KES', ZA: 'ZAR',
            GB: 'GBP', US: 'USD', CA: 'CAD', AE: 'AED', IN: 'INR', FR: 'EUR', DE: 'EUR'
        };
        const setCookie = (name, val) => {
            document.cookie = `${name}=${encodeURIComponent(val)}; path=/; max-age=7776000; SameSite=Lax`;
        };
        const applyCurrencyToPage = (curr) => {
            const fx = (window.NV_GEO?.currencies || {})[curr] || { symbol: '$', rate: 1, decimals: 2 };
            const rate = parseFloat(fx.rate) || 1;
            const dec = Number.isFinite(parseInt(fx.decimals, 10)) ? parseInt(fx.decimals, 10) : 2;
            const sym = fx.symbol || '$';
            const fmt = (usd) => `${sym}${(usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec })}`;

            document.querySelectorAll('[data-usd-price]').forEach((el) => {
                const usd = parseFloat(el.getAttribute('data-usd-price') || '0') || 0;
                el.textContent = fmt(usd);
            });

            // Convert standalone USD price elements across cards, cart, favourites & landing sections
            document.querySelectorAll('main span, main strong, main s, main p, main b, main td').forEach((el) => {
                if (el.closest('script, style, code, pre, [data-dev-playground]') || el.children.length > 0) return;
                const orig = el.dataset.nvUsdOrig ?? el.textContent;
                if (!/^\s*(?:From\s+)?\$\s*[\d,]+(?:\.\d{1,2})?(?:\s*(?:each|\/\s*mo|\/\s*yr))?\s*$/i.test(orig)) return;
                if (!el.dataset.nvUsdOrig) el.dataset.nvUsdOrig = orig;
                el.textContent = curr === 'USD'
                    ? orig
                    : orig.replace(/\$\s*([\d,]+(?:\.\d{1,2})?)/g, (_, num) => fmt(parseFloat(num.replace(/,/g, '')) || 0));
            });
        };
        window.__nvApplyCurrency = applyCurrencyToPage;

        const renderNavFlag = (country) => {
            if (!localeFlagEl) return;
            if (!country || country === 'GLOBAL') {
                localeFlagEl.innerHTML = '<i class="ri-global-line text-sm leading-none text-royal"></i>';
            } else {
                localeFlagEl.innerHTML = `<img src="assets/img/flags/${country.toLowerCase()}.svg" alt="" class="h-full w-full object-cover">`;
            }
        };
        const selectCountryOpt = (code, syncCurrency = false) => {
            if (countrySel) countrySel.value = code;
            if (syncCurrency && currencySel && COUNTRY_CUR_MAP[code]) {
                const mapped = COUNTRY_CUR_MAP[code];
                if (Array.from(currencySel.options).some((o) => o.value === mapped)) {
                    currencySel.value = mapped;
                }
            }
            flagOpts.forEach((b) => {
                const on = b.getAttribute('data-nav-flag-opt') === code;
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
                b.className = on
                    ? 'flex cursor-pointer items-center gap-2 rounded-xl border border-royal bg-[#EEF4FF] px-3 py-2 text-left text-xs font-semibold text-royal transition'
                    : 'flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-left text-xs font-semibold text-[#1E293B] transition hover:border-royal/40';
            });
        };
        flagOpts.forEach((btn) => {
            btn.addEventListener('click', () => {
                selectCountryOpt(btn.getAttribute('data-nav-flag-opt') || 'GLOBAL', true);
            });
        });

        const syncGeoLabels = () => {
            const geo = window.NV_GEO || {};
            const c = geo.country || 'GLOBAL';
            const cur = geo.currency || 'USD';
            selectCountryOpt(c, false);
            if (currencySel && cur) currencySel.value = cur;
            renderNavFlag(c);
            if (localeLabelEl) localeLabelEl.textContent = `${c === 'GLOBAL' ? 'Global' : c} · ${cur}`;
            if (cur !== 'USD') applyCurrencyToPage(cur);
        };
        syncGeoLabels();

        saveLocaleBtn?.addEventListener('click', () => {
            const country = (countrySel?.value || 'GLOBAL').toUpperCase();
            const curr = (currencySel?.value || 'USD').toUpperCase();
            setCookie('nv_country', country);
            setCookie('nv_currency', curr);
            if (window.NV_GEO) {
                window.NV_GEO.country = country;
                window.NV_GEO.currency = curr;
            }
            renderNavFlag(country);
            if (localeLabelEl) localeLabelEl.textContent = `${country === 'GLOBAL' ? 'Global' : country} · ${curr}`;

            applyCurrencyToPage(curr);
            document.dispatchEvent(new CustomEvent('nv:geo:changed', { detail: { country, currency: curr } }));
            closeNav();
        });

        // Sign Out Action
        signoutBtn?.addEventListener('click', () => {
            try { sessionStorage.removeItem('nv_session'); } catch (_) {}
            const url = new URL(window.location.href);
            if (url.searchParams.has('logged_in')) {
                url.searchParams.delete('logged_in');
                window.history.replaceState({}, '', url.toString());
            }
            syncAuthState();
            closeNav();
        });
    }

    // 12. Partners & White-Label: Interactive Storefront Brand Switcher
    const wlRoot = document.querySelector('[data-wl-switcher]');
    if (wlRoot) {
        const wlTabs = Array.from(wlRoot.querySelectorAll('[data-wl-brand]'));
        const brandNameEl = wlRoot.querySelector('[data-wl-name]');
        const domainEl = wlRoot.querySelector('[data-wl-domain]');
        const bannerEl = wlRoot.querySelector('[data-wl-banner]');
        const headlineEl = wlRoot.querySelector('[data-wl-headline]');

        wlTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                wlTabs.forEach((b) => {
                    const on = b === btn;
                    b.className = on
                        ? 'cursor-pointer rounded-full bg-royal px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs transition'
                        : 'cursor-pointer rounded-full bg-[#F5F6F9] px-3.5 py-1.5 text-xs font-semibold text-soft transition hover:text-dark';
                });
                if (brandNameEl) brandNameEl.textContent = btn.dataset.wlBrand || '';
                if (domainEl) domainEl.textContent = btn.dataset.wlDomain || '';
                if (headlineEl) headlineEl.textContent = btn.dataset.wlHeadline || '';
                if (bannerEl && btn.dataset.wlGradient) {
                    bannerEl.style.background = btn.dataset.wlGradient;
                }
            });
        });
    }

    // 13. Platform Showcase: 6-Workspace Segmented Tab Switcher
    const showcaseRoot = document.querySelector('[data-showcase]');
    if (showcaseRoot) {
        const scTabs = Array.from(showcaseRoot.querySelectorAll('[data-sc-tab]'));
        const scPanels = Array.from(showcaseRoot.querySelectorAll('[data-sc-panel]'));

        scTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.dataset.scTab;
                scTabs.forEach((t) => {
                    const on = t === tab;
                    t.setAttribute('aria-selected', on ? 'true' : 'false');
                    t.className = on
                        ? 'cursor-pointer rounded-full bg-royal px-4 py-2 text-xs font-semibold text-white shadow-xs transition sm:text-sm'
                        : 'cursor-pointer rounded-full px-4 py-2 text-xs font-medium text-soft transition hover:bg-white hover:text-dark sm:text-sm';
                });
                scPanels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.scPanel !== key);
                });
            });
        });
    }

    // 14. FAQ Accordion (akfaq.framer.website smooth height + opacity + live search)
    document.querySelectorAll('[data-faq-list]').forEach((faqRoot) => {
        const section = faqRoot.closest('[data-faq-section]');
        const items = Array.from(faqRoot.querySelectorAll('[data-faq-item]'));
        const searchInput = section?.querySelector('[data-faq-search]');
        const emptyMsg = section?.querySelector('[data-faq-empty]');

        const closeItem = (item) => {
            const btn = item.querySelector('[data-faq-btn]');
            const body = item.querySelector('[data-faq-body]');
            item.setAttribute('data-open', 'false');
            btn?.setAttribute('aria-expanded', 'false');
            if (body) {
                body.style.maxHeight = '0px';
                body.style.opacity = '0';
            }
        };

        const openItem = (item) => {
            const btn = item.querySelector('[data-faq-btn]');
            const body = item.querySelector('[data-faq-body]');
            item.setAttribute('data-open', 'true');
            btn?.setAttribute('aria-expanded', 'true');
            if (body) {
                body.style.maxHeight = `${body.scrollHeight}px`;
                body.style.opacity = '1';
            }
        };

        // Sync initially open item height cleanly
        items.forEach((item) => {
            const body = item.querySelector('[data-faq-body]');
            if (item.getAttribute('data-open') === 'true' && body) {
                body.style.maxHeight = `${body.scrollHeight}px`;
                body.style.opacity = '1';
            }
        });

        items.forEach((item) => {
            const btn = item.querySelector('[data-faq-btn]');
            btn?.addEventListener('click', () => {
                const isOpen = item.getAttribute('data-open') === 'true';
                items.forEach(closeItem);
                if (!isOpen) openItem(item);
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                let visible = 0;
                items.forEach((item) => {
                    const text = item.textContent.toLowerCase();
                    const match = !q || text.includes(q);
                    item.classList.toggle('hidden', !match);
                    if (match) visible += 1;
                });
                if (emptyMsg) {
                    emptyMsg.classList.toggle('hidden', visible > 0);
                }
            });
        }

        // Recalculate open panel height on resize
        window.addEventListener('resize', () => {
            items.forEach((item) => {
                if (item.getAttribute('data-open') === 'true') {
                    const body = item.querySelector('[data-faq-body]');
                    if (body) body.style.maxHeight = `${body.scrollHeight}px`;
                }
            });
        });
    });

    // 15. Travel eSIM Storefront (app/esim.php): Live Search, Local/Regional/Global Tabs, Country/Region Filter, Data Filter, Sort & Compatibility Checker
    const esimStore = document.querySelector('[data-esim-store]');
    if (esimStore) {
        const searchInput = esimStore.querySelector('[data-esim-search]');
        const clearBtn = esimStore.querySelector('[data-esim-clear]');
        const scopeTabs = Array.from(esimStore.querySelectorAll('[data-esim-tab]'));
        const dirBlocks = Array.from(esimStore.querySelectorAll('[data-esim-dir]'));
        const targetBtns = Array.from(esimStore.querySelectorAll('[data-esim-target-btn]'));
        const resetTargetBtns = Array.from(esimStore.querySelectorAll('[data-esim-reset-target]'));
        const dataFilterBtns = Array.from(esimStore.querySelectorAll('[data-esim-data-filter]'));
        const sortSelect = esimStore.querySelector('[data-esim-sort]');
        const grid = esimStore.querySelector('[data-esim-grid]');
        const items = Array.from(esimStore.querySelectorAll('[data-esim-item]'));
        const countEl = esimStore.querySelector('[data-esim-count]');
        const activeFilterEl = esimStore.querySelector('[data-esim-active-filter]');
        const emptyEl = esimStore.querySelector('[data-esim-empty]');
        const moreWrapEl = esimStore.querySelector('[data-esim-more-wrap]');
        const moreBtnEl = esimStore.querySelector('[data-esim-more]');
        const moreLabelEl = esimStore.querySelector('[data-esim-more-label]');
        const esimPageSize = 10;
        let esimShownLimit = esimPageSize;
        const resetAllBtn = esimStore.querySelector('[data-esim-reset-all]');
        const quickBtns = Array.from(esimStore.querySelectorAll('[data-esim-quick-scope]'));

        let state = {
            scope: esimStore.dataset.initialScope || 'country',
            target: (esimStore.dataset.initialTarget || '').toLowerCase(),
            query: '',
            dataTier: 'all',
            sort: 'popular',
        };

        const applyStoreFilters = () => {
            const q = state.query.trim().toLowerCase();

            // Sync scope tabs
            scopeTabs.forEach((btn) => {
                const on = btn.dataset.esimTab === state.scope;
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
                btn.className = on
                    ? 'cursor-pointer rounded-full bg-royal px-4 py-2 text-xs font-semibold text-white shadow-xs transition sm:px-5 sm:text-sm'
                    : 'cursor-pointer rounded-full px-4 py-2 text-xs font-semibold text-soft transition hover:text-dark sm:px-5 sm:text-sm';
            });

            // Show matching directory strip (hide when typing a free-text search)
            dirBlocks.forEach((dir) => {
                const show = !q && dir.dataset.esimDir === state.scope;
                dir.classList.toggle('hidden', !show);
            });

            // Sync target buttons + reset links
            targetBtns.forEach((btn) => {
                const on = btn.dataset.scope === state.scope && (btn.dataset.esimTargetBtn || '').toLowerCase() === state.target;
                btn.classList.toggle('border-royal', on);
                btn.classList.toggle('bg-royal/[0.05]', on);
                btn.classList.toggle('shadow-xs', on);
                btn.classList.toggle('border-slate-200/80', !on);
                btn.classList.toggle('bg-[#F9F9FA]', !on);
            });
            resetTargetBtns.forEach((b) => b.classList.toggle('hidden', !state.target));

            // Sync data tier pills
            dataFilterBtns.forEach((btn) => {
                const on = btn.dataset.esimDataFilter === state.dataTier;
                btn.className = on
                    ? 'cursor-pointer rounded-full bg-white px-3 py-1.5 font-semibold text-royal shadow-2xs transition'
                    : 'cursor-pointer rounded-full px-3 py-1.5 font-medium text-soft transition hover:text-dark';
            });

            // Sort DOM nodes in grid
            const sorted = [...items].sort((a, b) => {
                const pa = parseFloat(a.dataset.price || '0');
                const pb = parseFloat(b.dataset.price || '0');
                const ga = parseInt(a.dataset.gb || '0', 10) || 999;
                const gb = parseInt(b.dataset.gb || '0', 10) || 999;
                const da = parseInt(a.dataset.days || '0', 10);
                const db = parseInt(b.dataset.days || '0', 10);
                const popA = parseInt(a.dataset.pop || '0', 10);
                const popB = parseInt(b.dataset.pop || '0', 10);
                if (state.sort === 'price-asc') return pa - pb;
                if (state.sort === 'price-desc') return pb - pa;
                if (state.sort === 'data-desc') return gb - ga;
                if (state.sort === 'days-desc') return db - da;
                return popB - popA;
            });
            sorted.forEach((el) => grid?.appendChild(el));

            // Filter visibility + pagination (10 per page)
            let totalMatched = 0;
            let visibleCount = 0;
            sorted.forEach((el) => {
                const scope = el.dataset.scope || '';
                const target = (el.dataset.target || '').toLowerCase();
                const gb = parseInt(el.dataset.gb || '0', 10);
                const hay = el.dataset.searchText || '';

                const matchScope = q ? true : (state.scope === 'all' || scope === state.scope);
                const matchTarget = (!q && state.target) ? (target === state.target) : true;
                const matchQuery = !q || hay.includes(q);
                let matchData = true;
                if (state.dataTier === 'light') matchData = gb > 0 && gb <= 5;
                else if (state.dataTier === 'medium') matchData = gb >= 6 && gb <= 10;
                else if (state.dataTier === 'heavy') matchData = gb === 0 || gb >= 20;

                const matched = matchScope && matchTarget && matchQuery && matchData;
                if (matched) totalMatched++;
                const show = matched && totalMatched <= esimShownLimit;
                el.classList.toggle('hidden', !show);
                el.classList.toggle('flex', show);
                if (show) visibleCount++;
            });

            if (countEl) countEl.textContent = String(totalMatched);
            if (emptyEl) emptyEl.classList.toggle('hidden', totalMatched > 0);
            if (moreWrapEl) {
                const hasMore = totalMatched > visibleCount;
                moreWrapEl.classList.toggle('hidden', !hasMore);
                moreWrapEl.classList.toggle('flex', hasMore);
                if (moreLabelEl) moreLabelEl.textContent = `Showing ${visibleCount} of ${totalMatched}`;
            }
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', !q);
                clearBtn.classList.toggle('flex', Boolean(q));
            }
            if (activeFilterEl) {
                const badgeText = q ? `Matching "${state.query.trim()}"` : (state.target ? state.target.toUpperCase() : '');
                activeFilterEl.textContent = badgeText;
                activeFilterEl.classList.toggle('hidden', !badgeText);
            }
        };

        moreBtnEl?.addEventListener('click', () => {
            esimShownLimit += esimPageSize;
            applyStoreFilters();
        });

        scopeTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.scope = btn.dataset.esimTab || 'country';
                state.target = '';
                state.query = '';
                esimShownLimit = esimPageSize;
                if (searchInput) searchInput.value = '';
                applyStoreFilters();
            });
        });

        targetBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const nextTarget = (btn.dataset.esimTargetBtn || '').toLowerCase();
                state.target = state.target === nextTarget ? '' : nextTarget;
                esimShownLimit = esimPageSize;
                applyStoreFilters();
            });
        });

        resetTargetBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.target = '';
                esimShownLimit = esimPageSize;
                applyStoreFilters();
            });
        });

        dataFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.dataTier = btn.dataset.esimDataFilter || 'all';
                esimShownLimit = esimPageSize;
                applyStoreFilters();
            });
        });

        sortSelect?.addEventListener('change', () => {
            state.sort = sortSelect.value;
            esimShownLimit = esimPageSize;
            applyStoreFilters();
        });

        searchInput?.addEventListener('input', () => {
            state.query = searchInput.value;
            state.target = '';
            esimShownLimit = esimPageSize;
            applyStoreFilters();
        });

        clearBtn?.addEventListener('click', () => {
            state.query = '';
            if (searchInput) { searchInput.value = ''; searchInput.focus(); }
            applyStoreFilters();
        });

        quickBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.scope = btn.dataset.esimQuickScope || 'country';
                state.target = (btn.dataset.esimQuickTarget || '').toLowerCase();
                state.query = '';
                if (searchInput) searchInput.value = '';
                applyStoreFilters();
                document.getElementById('plans-catalog')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        resetAllBtn?.addEventListener('click', () => {
            state = { scope: 'all', target: '', query: '', dataTier: 'all', sort: 'popular' };
            if (searchInput) searchInput.value = '';
            if (sortSelect) sortSelect.value = 'popular';
            applyStoreFilters();
        });

        applyStoreFilters();

        // Inline Device Compatibility Checker
        const compatBox = esimStore.querySelector('[data-esim-compat]');
        if (compatBox) {
            const rawJson = compatBox.querySelector('[data-compat-json]')?.textContent || '{}';
            let devices = {};
            try { devices = JSON.parse(rawJson); } catch (_) { devices = {}; }
            const brandSel = compatBox.querySelector('[data-compat-brand]');
            const modelSel = compatBox.querySelector('[data-compat-model]');
            const resultEl = compatBox.querySelector('[data-compat-result]');

            brandSel?.addEventListener('change', () => {
                const brand = brandSel.value;
                const list = devices[brand] || [];
                if (modelSel) {
                    modelSel.innerHTML = '<option value="">Select model</option>';
                    list.forEach(([label, ok]) => {
                        const opt = document.createElement('option');
                        opt.value = String(ok);
                        opt.textContent = label;
                        modelSel.appendChild(opt);
                    });
                    modelSel.disabled = !list.length;
                }
                resultEl?.classList.add('hidden');
            });

            modelSel?.addEventListener('change', () => {
                if (!resultEl || modelSel.value === '') {
                    resultEl?.classList.add('hidden');
                    return;
                }
                const supported = modelSel.value === '1';
                resultEl.className = supported
                    ? 'mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs font-medium leading-relaxed text-emerald-900 sm:text-sm'
                    : 'mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs font-medium leading-relaxed text-amber-900 sm:text-sm';
                resultEl.innerHTML = supported
                    ? '<strong>Good news:</strong> This model supports eSIM as long as your phone is carrier unlocked. You can buy and install any NESVRA plan now.'
                    : '<strong>Check carefully:</strong> This model usually does not support eSIM (or depends on region/carrier lock). Dial <code>*#06#</code>, and if no EID appears, your phone cannot install an eSIM.';
            });
        }
    }

    // 16. Travel eSIM Plan Detail (app/esim-plan.php): In-Page Tier Picker, iOS/Android Tabs & Unlock Guard
    const esimDetail = document.querySelector('[data-esim-detail]');
    if (esimDetail) {
        const tierBtns = Array.from(esimDetail.querySelectorAll('[data-tier-btn]'));
        const planNameEl = esimDetail.querySelector('[data-detail-plan-name]');
        const dataEl = esimDetail.querySelector('[data-detail-data]');
        const daysEl = esimDetail.querySelector('[data-detail-days]');
        const speedBadgeEl = esimDetail.querySelector('[data-detail-speed-badge]');
        const speedEl = esimDetail.querySelector('[data-detail-speed]');
        const networksEl = esimDetail.querySelector('[data-detail-networks]');
        const idEl = esimDetail.querySelector('[data-detail-id]');
        const subEl = esimDetail.querySelector('[data-detail-sub]');
        const totalEl = esimDetail.querySelector('[data-detail-total]');
        const compatCheck = esimDetail.querySelector('[data-compat-confirm]');
        const compatWarn = esimDetail.querySelector('[data-compat-warn]');
        const feedbackEl = esimDetail.querySelector('[data-detail-feedback]');
        const buyBtn = esimDetail.querySelector('[data-detail-buy]');
        const cartBtn = esimDetail.querySelector('[data-detail-cart]');

        let currentName = planNameEl?.textContent?.trim() || '';
        let currentPrice = totalEl?.textContent?.trim() || '';
        let tierTypeFilter = 'all';
        let tierDaysFilter = 'all';

        const typeFilterBtns = Array.from(esimDetail.querySelectorAll('[data-tier-type-filter]'));
        const daysFilterBtns = Array.from(esimDetail.querySelectorAll('[data-tier-days-filter]'));
        const visibleCountEl = esimDetail.querySelector('[data-tier-visible-count]');
        const mobileBarName = document.querySelector('[data-mobile-bar-name]');
        const mobileBarPrice = document.querySelector('[data-mobile-bar-price]');
        const mobileBarBuy = document.querySelector('[data-mobile-bar-buy]');

        const applyTierFilters = () => {
            let shown = 0;
            tierBtns.forEach((b) => {
                const matchType = tierTypeFilter === 'all' || b.dataset.type === tierTypeFilter;
                const matchDays = tierDaysFilter === 'all' || b.dataset.daysNum === tierDaysFilter;
                const show = matchType && matchDays;
                b.classList.toggle('hidden', !show);
                b.classList.toggle('flex', show);
                if (show) shown++;
            });
            if (visibleCountEl) visibleCountEl.textContent = String(shown);

            typeFilterBtns.forEach((tb) => {
                const on = tb.dataset.tierTypeFilter === tierTypeFilter;
                tb.className = on
                    ? 'cursor-pointer rounded-full bg-white px-2.5 py-1 font-semibold text-royal shadow-2xs transition'
                    : 'cursor-pointer rounded-full px-2.5 py-1 font-medium text-soft transition hover:text-dark';
            });
            daysFilterBtns.forEach((db) => {
                const on = db.dataset.tierDaysFilter === tierDaysFilter;
                db.className = on
                    ? 'cursor-pointer rounded-full border border-royal bg-royal px-2.5 py-1 text-[11px] font-semibold text-white transition'
                    : 'cursor-pointer rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-soft transition hover:border-royal/40 hover:text-dark';
            });
        };

        typeFilterBtns.forEach((tb) => {
            tb.addEventListener('click', () => {
                tierTypeFilter = tb.dataset.tierTypeFilter || 'all';
                applyTierFilters();
            });
        });
        daysFilterBtns.forEach((db) => {
            db.addEventListener('click', () => {
                tierDaysFilter = db.dataset.tierDaysFilter || 'all';
                applyTierFilters();
            });
        });

        tierBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                tierBtns.forEach((b) => {
                    const on = b === btn;
                    b.classList.toggle('border-royal', on);
                    b.classList.toggle('bg-royal/[0.04]', on);
                    b.classList.toggle('ring-1', on);
                    b.classList.toggle('ring-royal', on);
                    b.classList.toggle('border-slate-200/80', !on);
                    b.classList.toggle('bg-[#F9F9FA]', !on);
                });
                currentName = btn.dataset.name || '';
                currentPrice = `$${btn.dataset.price || '0.00'}`;
                if (planNameEl) planNameEl.textContent = currentName;
                if (dataEl) dataEl.textContent = btn.dataset.data || '';
                if (daysEl) daysEl.textContent = btn.dataset.days || '';
                if (speedBadgeEl) speedBadgeEl.textContent = btn.dataset.speedBadge || '';
                if (speedEl) speedEl.textContent = btn.dataset.speed || '';
                if (networksEl) networksEl.textContent = btn.dataset.networks || '';
                if (idEl) idEl.textContent = btn.dataset.id || '';
                if (subEl) subEl.textContent = currentPrice;
                if (totalEl) totalEl.textContent = currentPrice;
                if (mobileBarName) mobileBarName.textContent = currentName;
                if (mobileBarPrice) mobileBarPrice.textContent = currentPrice;
                if (btn.dataset.slug) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('plan', btn.dataset.slug);
                    window.history.replaceState({}, '', url.toString());
                }
            });
        });

        // Unified Details Tabs: Specs & networks | How to install
        const infoRoot = esimDetail.querySelector('[data-detail-info-tabs]');
        if (infoRoot) {
            const infoBtns = Array.from(infoRoot.querySelectorAll('[data-info-tab]'));
            const infoPanels = Array.from(infoRoot.querySelectorAll('[data-info-panel]'));
            infoBtns.forEach((b) => {
                b.addEventListener('click', () => {
                    const k = b.dataset.infoTab;
                    infoBtns.forEach((x) => {
                        const on = x === b;
                        x.setAttribute('aria-selected', on ? 'true' : 'false');
                        x.className = on
                            ? 'cursor-pointer rounded-full bg-royal px-4 py-1.5 font-semibold text-white transition'
                            : 'cursor-pointer rounded-full px-4 py-1.5 font-medium text-soft transition hover:text-dark';
                    });
                    infoPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.infoPanel !== k));
                });
            });
        }

        // Mobile sticky bottom bar buy trigger
        mobileBarBuy?.addEventListener('click', () => {
            if (!compatCheck?.checked) {
                document.getElementById('plan-checkout-card')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                compatWarn?.classList.remove('hidden');
                return;
            }
            requireCompat('Proceeding with');
        });

        // iPhone / Android install tab switcher
        const instRoot = esimDetail.querySelector('[data-install-tabs]');
        if (instRoot) {
            const instBtns = Array.from(instRoot.querySelectorAll('[data-inst-tab]'));
            const instPanels = Array.from(instRoot.querySelectorAll('[data-inst-panel]'));
            instBtns.forEach((b) => {
                b.addEventListener('click', () => {
                    const k = b.dataset.instTab;
                    instBtns.forEach((x) => {
                        const on = x === b;
                        x.className = on
                            ? 'cursor-pointer rounded-full bg-white px-3.5 py-1.5 font-semibold text-royal shadow-2xs transition'
                            : 'cursor-pointer rounded-full px-3.5 py-1.5 font-medium text-soft transition hover:text-dark';
                    });
                    instPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.instPanel !== k));
                });
            });
        }

        // Checkout / Cart unlock confirmation guard
        const requireCompat = (actionLabel) => {
            if (!compatCheck?.checked) {
                compatWarn?.classList.remove('hidden');
                feedbackEl?.classList.add('hidden');
                compatCheck?.focus();
                return;
            }
            compatWarn?.classList.add('hidden');
            if (feedbackEl) {
                feedbackEl.classList.remove('hidden');
                feedbackEl.textContent = `${actionLabel}: ${currentName} (${currentPrice}) ready for checkout.`;
            }
        };

        compatCheck?.addEventListener('change', () => {
            if (compatCheck.checked) compatWarn?.classList.add('hidden');
        });
        buyBtn?.addEventListener('click', () => requireCompat('Proceeding with'));
        cartBtn?.addEventListener('click', () => requireCompat('Added to cart'));
    }

    // 17. Unified Tabbed eSIM Setup Hub (app/esim-setup.php)
    const setupHub = document.querySelector('[data-setup-hub]');
    if (setupHub) {
        const sTabs = Array.from(setupHub.querySelectorAll('[data-setup-tab]'));
        const sPanels = Array.from(setupHub.querySelectorAll('[data-setup-panel]'));

        sTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.setupTab || 'compatibility';
                sTabs.forEach((t) => {
                    const on = t === btn;
                    t.setAttribute('aria-selected', on ? 'true' : 'false');
                    t.className = on
                        ? 'inline-flex cursor-pointer items-center gap-2 rounded-full bg-royal px-4 py-2 text-xs font-semibold text-white shadow-xs transition sm:text-sm'
                        : 'inline-flex cursor-pointer items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold text-soft transition hover:bg-[#F5F6F9] hover:text-dark sm:text-sm';
                });
                sPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.setupPanel !== key));
                const url = new URL(window.location.href);
                url.searchParams.set('tab', key);
                window.history.replaceState({}, '', url.toString());
            });
        });

        // Installation iPhone / Android switcher inside hub
        const hubInst = setupHub.querySelector('[data-install-tabs]');
        if (hubInst) {
            const iBtns = Array.from(hubInst.querySelectorAll('[data-inst-tab]'));
            const iPanels = Array.from(hubInst.querySelectorAll('[data-inst-panel]'));
            iBtns.forEach((b) => {
                b.addEventListener('click', () => {
                    const k = b.dataset.instTab;
                    iBtns.forEach((x) => {
                        const on = x === b;
                        x.className = on
                            ? 'cursor-pointer rounded-full bg-royal px-4 py-1.5 font-semibold text-white transition'
                            : 'cursor-pointer rounded-full px-4 py-1.5 font-medium text-soft transition hover:text-dark';
                    });
                    iPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.instPanel !== k));
                });
            });
        }

        // Device compatibility checker inside hub
        const compatBox = setupHub.querySelector('[data-esim-compat]');
        if (compatBox) {
            const rawJson = compatBox.querySelector('[data-compat-json]')?.textContent || '{}';
            let devices = {};
            try { devices = JSON.parse(rawJson); } catch (_) { devices = {}; }
            const brandSel = compatBox.querySelector('[data-compat-brand]');
            const modelSel = compatBox.querySelector('[data-compat-model]');
            const resultEl = compatBox.querySelector('[data-compat-result]');

            brandSel?.addEventListener('change', () => {
                const list = devices[brandSel.value] || [];
                if (modelSel) {
                    modelSel.innerHTML = '<option value="">Select model</option>';
                    list.forEach(([label, ok]) => {
                        const opt = document.createElement('option');
                        opt.value = String(ok);
                        opt.textContent = label;
                        modelSel.appendChild(opt);
                    });
                    modelSel.disabled = !list.length;
                }
                resultEl?.classList.add('hidden');
            });

            modelSel?.addEventListener('change', () => {
                if (!resultEl || modelSel.value === '') {
                    resultEl?.classList.add('hidden');
                    return;
                }
                const supported = modelSel.value === '1';
                resultEl.className = supported
                    ? 'mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium leading-relaxed text-emerald-900'
                    : 'mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium leading-relaxed text-amber-900';
                resultEl.innerHTML = supported
                    ? '<strong>Good news:</strong> This model supports eSIM as long as your phone is carrier unlocked. You can buy and install any NESVRA plan now.'
                    : '<strong>Check carefully:</strong> This model usually does not support eSIM (or depends on region/carrier lock). Dial <code>*#06#</code>, and if no EID appears, your phone cannot install an eSIM.';
            });
        }
    }

    // 18. Unified International Airtime, Data & Bulk CSV Page (app/airtime.php)
    const airtimePage = document.querySelector('[data-airtime-page]');
    if (airtimePage) {
        const cfgRaw = airtimePage.querySelector('[data-recharge-config]')?.textContent || '{}';
        let cfg = { countries: {}, bundles: [] };
        try { cfg = JSON.parse(cfgRaw); } catch (_) {}

        const modeBtns = Array.from(airtimePage.querySelectorAll('[data-rc-mode]'));
        const formView = airtimePage.querySelector('[data-rc-form-view]');
        const bulkView = airtimePage.querySelector('[data-rc-bulk-view]');
        const airtimePanel = airtimePage.querySelector('[data-rc-airtime-panel]');
        const dataPanel = airtimePage.querySelector('[data-rc-data-panel]');

        const countrySel = airtimePage.querySelector('[data-rc-country]');
        const flagImg = airtimePage.querySelector('[data-rc-flag]');
        const dialEl = airtimePage.querySelector('[data-rc-dial]');
        const phoneInput = airtimePage.querySelector('[data-rc-phone]');
        const phoneHint = airtimePage.querySelector('[data-rc-phone-hint]');
        const opsWrap = airtimePage.querySelector('[data-rc-operators]');
        const detectBadge = airtimePage.querySelector('[data-rc-detect-badge]');

        const amtBtns = Array.from(airtimePage.querySelectorAll('[data-rc-amt]'));
        const customInput = airtimePage.querySelector('[data-rc-custom]');
        const bundlesWrap = airtimePage.querySelector('[data-rc-bundles]');

        const escHtml = (value) => String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        const getActiveBundles = () => {
            const c = cfg.countries[rc.country];
            const rawPlans = c?.operators?.[rc.operatorIdx]?.data_plans;
            if (Array.isArray(rawPlans) && rawPlans.length > 0) {
                return rawPlans.map((plan) => {
                    const label = String(plan.label || '').trim();
                    const validity = String(plan.validity || '').trim();
                    const tier = String(plan.tier || '').trim();
                    const gbMatch = label.match(/(\d+(?:\.\d+)?)/);
                    const daysMatch = validity.match(/(\d+)/);
                    const days = daysMatch ? parseInt(daysMatch[1], 10) : (parseInt(plan.days, 10) || 0);
                    return {
                        label: label || (plan.gb != null ? `${plan.gb} GB` : ''),
                        name: validity ? `${label} · ${validity}` : (label || String(plan.name || '')),
                        gb: gbMatch ? parseFloat(gbMatch[1]) : (Number(plan.gb) || 0),
                        days,
                        validity: validity || (days > 0 ? `${days} days` : ''),
                        tag: plan.popular ? 'Popular' : (tier || String(plan.tag || '')),
                        price: Number(plan.price_usd ?? plan.price ?? 0),
                        popular: Boolean(plan.popular),
                    };
                });
            }
            return Array.isArray(cfg.bundles) ? cfg.bundles.map((b) => {
                const days = parseInt(b.days, 10) || 0;
                const label = b.label ? String(b.label) : (b.gb != null ? `${b.gb} GB` : '');
                return {
                    label,
                    name: String(b.name || (days > 0 ? `${label} · ${days} days` : label)),
                    gb: Number(b.gb) || 0,
                    days,
                    validity: String(b.validity || (days > 0 ? `${days} days` : '')),
                    tag: String(b.tag || ''),
                    price: Number(b.price ?? 0),
                    popular: b.tag === 'Popular' || Boolean(b.popular),
                };
            }) : [];
        };

        const pickDefaultBundleIdx = (bundles) => {
            if (!bundles.length) return 0;
            if (bundles[3] && bundles[3].popular) return 3;
            const popIdx = bundles.findIndex((b) => b.popular);
            if (popIdx >= 0) return popIdx;
            return bundles.length > 3 ? 3 : 0;
        };

        const renderBundles = (resetToDefault = false) => {
            if (!bundlesWrap) return;
            const bundles = getActiveBundles();
            if (!bundles.length) {
                rc.bundleIdx = 0;
                bundlesWrap.innerHTML = '';
                return;
            }
            if (resetToDefault || rc.bundleIdx < 0 || rc.bundleIdx >= bundles.length) {
                rc.bundleIdx = pickDefaultBundleIdx(bundles);
            }
            bundlesWrap.innerHTML = bundles.map((bd, bi) => {
                const on = bi === rc.bundleIdx;
                const cls = on
                    ? 'flex cursor-pointer flex-col justify-between rounded-xl border border-royal bg-royal/[0.04] p-4 text-left ring-1 ring-royal transition'
                    : 'flex cursor-pointer flex-col justify-between rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] p-4 text-left transition hover:border-royal/35 hover:bg-white';
                const daysChip = bd.days > 0 ? `${bd.days}d` : (bd.validity || '');
                return `<button type="button" data-rc-bundle="${bi}" data-price="${Number(bd.price).toFixed(2)}" data-name="${escHtml(bd.name)}" data-days="${escHtml(bd.validity)}" class="${cls}">`
                    + `<div class="flex items-center justify-between gap-1">`
                    + `<span class="font-heading text-lg font-semibold text-[#111827]">${escHtml(bd.label)}</span>`
                    + `<span class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#6B7280] ring-1 ring-[#E5E7EB]">${escHtml(daysChip)}</span>`
                    + `</div>`
                    + `<p class="mt-0.5 text-xs font-medium text-[#6B7280]">${escHtml(bd.tag)}</p>`
                    + `<span class="mt-3 block font-heading text-xl font-semibold text-royal">$${Number(bd.price).toFixed(2)}</span>`
                    + `</button>`;
            }).join('');
        };

        const payTotalEl = airtimePage.querySelector('[data-rc-pay-total]');
        const receiveLabelEl = airtimePage.querySelector('[data-rc-receive-label]');
        const receiveValEl = airtimePage.querySelector('[data-rc-receive-val]');
        const rateNoteEl = airtimePage.querySelector('[data-rc-rate-note]');
        const sumRecipientEl = airtimePage.querySelector('[data-rc-summary-recipient]');
        const sumNetworkEl = airtimePage.querySelector('[data-rc-summary-network]');
        const step3TitleEl = airtimePage.querySelector('[data-rc-step3-title]');
        const feedbackEl = airtimePage.querySelector('[data-rc-feedback]');
        const buyBtn = airtimePage.querySelector('[data-rc-buy]');
        const cartBtn = airtimePage.querySelector('[data-rc-cart]');
        const saveBtn = airtimePage.querySelector('[data-rc-save]');
        const recentsWrap = airtimePage.querySelector('[data-rc-recents-wrap]');
        const recentsEl = airtimePage.querySelector('[data-rc-recents]');

        let rc = {
            mode: airtimePage.dataset.initialMode || 'airtime',
            country: airtimePage.dataset.initialCountry || 'NG',
            operatorIdx: 0,
            amount: 10,
            bundleIdx: 3,
        };

        const renderOperators = (autoDetect = false) => {
            const c = cfg.countries[rc.country];
            if (!c || !opsWrap) return;
            const digits = (phoneInput?.value || '').replace(/\D/g, '').replace(/^0+/, '');

            if (autoDetect && digits.length >= 2) {
                const prevOpIdx = rc.operatorIdx;
                let matched = -1;
                c.operators.forEach((op, idx) => {
                    if (op.prefixes.some((pf) => digits.startsWith(pf))) matched = idx;
                });
                if (matched >= 0) {
                    rc.operatorIdx = matched;
                    if (detectBadge) detectBadge.textContent = `Suggested: ${c.operators[matched].name}`;
                    if (rc.mode === 'data' && matched !== prevOpIdx) {
                        renderBundles(true);
                    }
                } else if (detectBadge) {
                    detectBadge.textContent = 'Confirm carrier below';
                }
            } else if (detectBadge && !digits.length) {
                detectBadge.textContent = '';
            }

            opsWrap.innerHTML = '';
            c.operators.forEach((op, idx) => {
                const on = idx === rc.operatorIdx;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = on
                    ? 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl border border-royal bg-royal/[0.05] px-3 py-2.5 text-xs font-bold text-royal ring-1 ring-royal transition'
                    : 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3 py-2.5 text-xs font-semibold text-dark transition hover:border-royal/35 hover:bg-white';
                btn.innerHTML = op.logo
                    ? `<img src="${op.logo}" alt="${op.name}" class="h-5 w-5 object-contain"><span>${op.name}</span>`
                    : `<i class="ri-signal-tower-line text-sm text-emerald-600"></i><span>${op.name}</span>`;
                btn.addEventListener('click', () => {
                    const changed = rc.operatorIdx !== idx;
                    rc.operatorIdx = idx;
                    if (detectBadge) detectBadge.textContent = `Selected: ${op.name}`;
                    renderOperators(false);
                    if (rc.mode === 'data' && changed) renderBundles(true);
                    syncSummary();
                });
                opsWrap.appendChild(btn);
            });
        };

        const syncSummary = () => {
            const c = cfg.countries[rc.country];
            if (!c) return;
            const digits = (phoneInput?.value || '').replace(/\D/g, '').replace(/^0+/, '');
            if (sumRecipientEl) {
                sumRecipientEl.textContent = digits ? `${c.dial} ${digits}` : `${c.name} (${c.dial})`;
            }
            if (sumNetworkEl) {
                sumNetworkEl.textContent = c.operators[rc.operatorIdx]?.name || 'Select carrier';
            }
            if (step3TitleEl) {
                step3TitleEl.textContent = rc.mode === 'data' ? 'Choose a data bundle' : 'Choose top-up amount';
            }
            if (rc.mode === 'airtime') {
                const amt = Math.max(1, Math.min(200, Number(rc.amount) || 10));
                const localAmt = amt * c.rate;
                const formatted = c.dec === 0
                    ? `${c.symbol}${Math.round(localAmt).toLocaleString()}`
                    : `${c.symbol}${localAmt.toLocaleString(undefined, { minimumFractionDigits: c.dec, maximumFractionDigits: c.dec })}`;
                if (payTotalEl) payTotalEl.textContent = `$${amt.toFixed(2)}`;
                if (receiveLabelEl) receiveLabelEl.textContent = 'Recipient receives ~';
                if (receiveValEl) receiveValEl.textContent = formatted;
                if (rateNoteEl) rateNoteEl.innerHTML = `1 USD ≈ ${c.symbol}${c.rate.toLocaleString()} &bull; Fee: <strong class="text-emerald-600">$0.00</strong>`;
            } else {
                const bundles = getActiveBundles();
                if (!bundles.length) return;
                if (rc.bundleIdx < 0 || rc.bundleIdx >= bundles.length) {
                    rc.bundleIdx = pickDefaultBundleIdx(bundles);
                }
                const b = bundles[rc.bundleIdx] || bundles[0];
                if (!b) return;
                if (payTotalEl) payTotalEl.textContent = `$${Number(b.price).toFixed(2)}`;
                if (receiveLabelEl) receiveLabelEl.textContent = 'Data bundle';
                if (receiveValEl) receiveValEl.textContent = b.days > 0 ? `${b.label} · ${b.days}d` : b.label;
                if (rateNoteEl) rateNoteEl.innerHTML = `${escHtml(b.name)} &bull; Fee: <strong class="text-emerald-600">$0.00</strong>`;
            }
        };

        const syncMode = () => {
            modeBtns.forEach((b) => {
                const on = b.dataset.rcMode === rc.mode;
                b.setAttribute('aria-selected', on ? 'true' : 'false');
                b.className = on
                    ? 'cursor-pointer rounded-xl bg-royal py-2.5 text-xs font-semibold text-white shadow-xs transition sm:text-sm'
                    : 'cursor-pointer rounded-xl py-2.5 text-xs font-semibold text-soft transition hover:text-dark sm:text-sm';
            });
            formView?.classList.toggle('hidden', rc.mode === 'bulk');
            bulkView?.classList.toggle('hidden', rc.mode !== 'bulk');
            airtimePanel?.classList.toggle('hidden', rc.mode !== 'airtime');
            dataPanel?.classList.toggle('hidden', rc.mode !== 'data');
            if (rc.mode === 'data') renderBundles(false);
            syncSummary();
        };

        const syncCountry = () => {
            const c = cfg.countries[rc.country];
            if (!c) return;
            rc.operatorIdx = 0;
            if (countrySel) countrySel.value = rc.country;
            if (flagImg) flagImg.src = `assets/img/flags/${rc.country.toLowerCase()}.svg`;
            if (dialEl) dialEl.textContent = c.dial;
            if (phoneInput) phoneInput.placeholder = c.example;
            if (phoneHint) phoneHint.textContent = `Enter ${c.len} digits without the leading zero.`;
            renderOperators(false);
            if (rc.mode === 'data') renderBundles(true);
            syncSummary();
        };

        modeBtns.forEach((b) => b.addEventListener('click', () => {
            rc.mode = b.dataset.rcMode || 'airtime';
            syncMode();
        }));

        countrySel?.addEventListener('change', () => {
            rc.country = countrySel.value;
            syncCountry();
        });

        airtimePage.querySelectorAll('[data-jump-mode]').forEach((btn) => {
            btn.addEventListener('click', () => {
                rc.mode = btn.dataset.jumpMode || 'airtime';
                syncMode();
                document.getElementById('recharge-tool')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        airtimePage.querySelectorAll('[data-quick-country]').forEach((btn) => {
            btn.addEventListener('click', () => {
                rc.country = btn.dataset.quickCountry || 'NG';
                if (rc.mode === 'bulk') rc.mode = 'airtime';
                syncMode();
                syncCountry();
                document.getElementById('recharge-tool')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        phoneInput?.addEventListener('input', () => {
            const c = cfg.countries[rc.country];
            const cleaned = phoneInput.value.replace(/\D/g, '').replace(/^0+/, '');
            if (cleaned !== phoneInput.value.replace(/\D/g, '') && phoneInput.value.startsWith('0')) {
                phoneInput.value = cleaned;
            }
            if (c && phoneHint) {
                if (!cleaned.length) {
                    phoneHint.className = 'mt-1.5 text-[11px] font-medium text-soft';
                    phoneHint.textContent = `Enter ${c.len} digits without the leading zero.`;
                } else if (cleaned.length === c.len) {
                    phoneHint.className = 'mt-1.5 text-[11px] font-semibold text-emerald-600';
                    phoneHint.textContent = `Valid ${c.name} number format.`;
                } else {
                    phoneHint.className = 'mt-1.5 text-[11px] font-medium text-amber-700';
                    phoneHint.textContent = `${cleaned.length} of ${c.len} digits entered.`;
                }
            }
            renderOperators(true);
            syncSummary();
        });

        amtBtns.forEach((b) => {
            b.addEventListener('click', () => {
                rc.amount = parseFloat(b.dataset.rcAmt || '10');
                if (customInput) customInput.value = String(rc.amount);
                amtBtns.forEach((x) => {
                    const on = x === b;
                    x.className = on
                        ? 'cursor-pointer rounded-full border border-royal bg-royal px-5 py-2.5 text-sm font-bold text-white shadow-xs transition'
                        : 'cursor-pointer rounded-full border border-slate-200 bg-[#F9F9FA] px-5 py-2.5 text-sm font-bold text-dark transition hover:border-royal/40 hover:bg-white';
                });
                syncSummary();
            });
        });

        customInput?.addEventListener('input', () => {
            const val = parseFloat(customInput.value);
            if (!Number.isNaN(val) && val > 0) {
                rc.amount = val;
                amtBtns.forEach((x) => {
                    x.className = 'cursor-pointer rounded-2xl border border-slate-200 bg-[#F9F9FA] py-2.5 text-sm font-bold text-dark transition hover:border-royal/40 hover:bg-white';
                });
                syncSummary();
            }
        });

        bundlesWrap?.addEventListener('click', (ev) => {
            const b = ev.target.closest('[data-rc-bundle]');
            if (!b || !bundlesWrap.contains(b)) return;
            const idx = parseInt(b.dataset.rcBundle || '0', 10);
            if (Number.isNaN(idx)) return;
            rc.bundleIdx = idx;
            Array.from(bundlesWrap.querySelectorAll('[data-rc-bundle]')).forEach((x) => {
                const on = x === b;
                x.classList.toggle('border-royal', on);
                x.classList.toggle('bg-royal/[0.04]', on);
                x.classList.toggle('ring-1', on);
                x.classList.toggle('ring-royal', on);
                x.classList.toggle('border-[#E5E7EB]', !on);
                x.classList.toggle('bg-[#FAFBFB]', !on);
            });
            syncSummary();
        });

        // Recent saved numbers (localStorage)
        const RECENTS_KEY = 'nv_rc_recents';
        const loadRecents = () => {
            try { return JSON.parse(localStorage.getItem(RECENTS_KEY) || '[]'); } catch (_) { return []; }
        };
        const renderRecents = () => {
            const list = loadRecents();
            if (!recentsWrap || !recentsEl) return;
            recentsWrap.classList.toggle('hidden', !list.length);
            recentsEl.innerHTML = '';
            list.slice(0, 5).forEach((item) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#F5F6F9] px-3 py-1.5 text-xs font-semibold text-dark transition hover:bg-royal hover:text-white';
                chip.textContent = `${item.country} ${item.dial}${item.phone}`;
                chip.addEventListener('click', () => {
                    rc.country = item.country;
                    syncCountry();
                    if (phoneInput) {
                        phoneInput.value = item.phone;
                        phoneInput.dispatchEvent(new Event('input'));
                    }
                });
                recentsEl.appendChild(chip);
            });
        };

        const showMsg = (msg, ok = true) => {
            if (!feedbackEl) return;
            feedbackEl.className = ok
                ? 'rounded-xl bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800'
                : 'rounded-xl bg-amber-50 px-3.5 py-2.5 text-xs font-semibold text-amber-800';
            feedbackEl.textContent = msg;
        };

        const handleAction = (label) => {
            const c = cfg.countries[rc.country];
            const digits = (phoneInput?.value || '').replace(/\D/g, '').replace(/^0+/, '');
            if (!c || digits.length < 7) {
                showMsg(`Please enter a valid ${c?.name || ''} phone number first.`, false);
                phoneInput?.focus();
                return;
            }
            const opName = c.operators[rc.operatorIdx]?.name || 'Network';
            const total = payTotalEl?.textContent || '';
            showMsg(`${label}: ${opName} ${c.dial}${digits} (${total}) ready for checkout.`, true);
        };

        buyBtn?.addEventListener('click', () => handleAction('Ready to send'));
        cartBtn?.addEventListener('click', () => handleAction('Added to cart'));
        saveBtn?.addEventListener('click', () => {
            const c = cfg.countries[rc.country];
            const digits = (phoneInput?.value || '').replace(/\D/g, '').replace(/^0+/, '');
            if (!c || digits.length < 7) {
                showMsg('Enter a phone number before saving.', false);
                return;
            }
            const list = loadRecents().filter((r) => !(r.country === rc.country && r.phone === digits));
            list.unshift({ country: rc.country, dial: c.dial, phone: digits });
            try { localStorage.setItem(RECENTS_KEY, JSON.stringify(list.slice(0, 6))); } catch (_) {}
            renderRecents();
            showMsg(`Saved ${c.dial}${digits} to this device.`, true);
        });

        // Bulk CSV Checker
        const csvInput = airtimePage.querySelector('[data-rc-csv]');
        const csvResult = airtimePage.querySelector('[data-rc-csv-result]');
        const sampleBtn = airtimePage.querySelector('[data-rc-csv-sample]');

        csvInput?.addEventListener('change', () => {
            const file = csvInput.files?.[0];
            if (!file || !csvResult) return;
            const reader = new FileReader();
            reader.onload = () => {
                const lines = String(reader.result || '').trim().split(/\r?\n/).filter(Boolean);
                let ok = 0, bad = 0;
                lines.forEach((ln, idx) => {
                    if (idx === 0 && /country/i.test(ln)) return;
                    const parts = ln.split(',').map((s) => s.trim());
                    if (parts.length >= 3 && cfg.countries[parts[0].toUpperCase()] && parts[1].replace(/\D/g, '').length >= 7 && parseFloat(parts[2]) >= 1) {
                        ok++;
                    } else {
                        bad++;
                    }
                });
                csvResult.classList.remove('hidden');
                csvResult.innerHTML = `<strong class="text-dark">${file.name}:</strong> <span class="font-semibold text-emerald-700">${ok} valid row(s)</span>${bad ? `, <span class="font-semibold text-amber-700">${bad} row(s) need review</span>` : ''}.`;
            };
            reader.readAsText(file);
        });

        sampleBtn?.addEventListener('click', () => {
            const blob = new Blob(["country,phone,amount\nNG,8031234567,5\nGH,241234567,10\nKE,712345678,3\n"], { type: 'text/csv' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'nesvra-bulk-recharge-sample.csv';
            a.click();
            setTimeout(() => URL.revokeObjectURL(a.href), 500);
        });

        syncMode();
        syncCountry();
        renderRecents();
    }

    // 19. Gift Cards Storefront (app/gift-cards.php): Live Search, Category Pills & Sort
    const giftStore = document.querySelector('[data-gift-store]');
    if (giftStore) {
        const searchIn = giftStore.querySelector('[data-gc-search]');
        const catBtns = Array.from(giftStore.querySelectorAll('[data-gc-cat]'));
        const sortSel = giftStore.querySelector('[data-gc-sort]');
        const grid = giftStore.querySelector('[data-gc-grid]');
        const items = Array.from(giftStore.querySelectorAll('[data-gc-item]'));
        const countEl = giftStore.querySelector('[data-gc-count]');
        const emptyEl = giftStore.querySelector('[data-gc-empty]');
        const resetBtn = giftStore.querySelector('[data-gc-reset]');
        const moreWrap = giftStore.querySelector('[data-gc-more-wrap]');
        const moreBtn = giftStore.querySelector('[data-gc-more]');
        const moreLabel = giftStore.querySelector('[data-gc-more-label]');
        const brandBar = giftStore.querySelector('[data-gc-brand-bar]');
        const clearBrandBtn = giftStore.querySelector('[data-gc-clear-brand]');
        const pageSize = parseInt(giftStore.dataset.pageSize || '10', 10) || 10;

        let gcState = { cat: giftStore.dataset.initialCat || 'all', brand: (giftStore.dataset.initialBrand || '').toLowerCase(), q: '', sort: 'popular', limit: pageSize };

        const applyGiftFilters = () => {
            const q = gcState.q.trim().toLowerCase();
            catBtns.forEach((b) => {
                const on = b.dataset.gcCat === gcState.cat;
                b.className = on
                    ? 'cursor-pointer rounded-full bg-[#1D1B2E] px-4 py-2 text-xs font-semibold text-white shadow-xs transition sm:text-sm'
                    : 'cursor-pointer rounded-full bg-[#F5F6F9] px-4 py-2 text-xs font-semibold text-soft transition hover:text-dark sm:text-sm';
            });

            const sorted = [...items].sort((a, b) => {
                const pa = parseFloat(a.dataset.price || '0');
                const pb = parseFloat(b.dataset.price || '0');
                const na = a.dataset.name || '';
                const nb = b.dataset.name || '';
                const popA = parseInt(a.dataset.pop || '0', 10);
                const popB = parseInt(b.dataset.pop || '0', 10);
                if (gcState.sort === 'price-asc') return pa - pb;
                if (gcState.sort === 'price-desc') return pb - pa;
                if (gcState.sort === 'name') return na.localeCompare(nb);
                return popB - popA;
            });
            sorted.forEach((el) => grid?.appendChild(el));

            let matched = 0;
            let shown = 0;
            sorted.forEach((el) => {
                const ok = (gcState.cat === 'all' || el.dataset.sub === gcState.cat)
                    && (!gcState.brand || el.dataset.brand === gcState.brand)
                    && (!q || (el.dataset.hay || '').includes(q));
                if (ok) matched++;
                const visible = ok && matched <= gcState.limit;
                el.classList.toggle('hidden', !visible);
                if (visible) shown++;
            });
            if (brandBar) brandBar.classList.toggle('hidden', !gcState.brand);
            if (countEl) countEl.textContent = String(matched);
            if (emptyEl) emptyEl.classList.toggle('hidden', matched > 0);
            if (moreWrap) {
                const hasMore = matched > shown;
                moreWrap.classList.toggle('hidden', !hasMore);
                moreWrap.classList.toggle('flex', hasMore);
                if (moreLabel) moreLabel.textContent = `Showing ${shown} of ${matched}`;
            }
        };

        catBtns.forEach((b) => b.addEventListener('click', () => { gcState.cat = b.dataset.gcCat || 'all'; gcState.limit = pageSize; applyGiftFilters(); }));
        sortSel?.addEventListener('change', () => { gcState.sort = sortSel.value; gcState.limit = pageSize; applyGiftFilters(); });
        searchIn?.addEventListener('input', () => { gcState.q = searchIn.value; gcState.limit = pageSize; applyGiftFilters(); });
        moreBtn?.addEventListener('click', () => { gcState.limit += pageSize; applyGiftFilters(); });
        clearBrandBtn?.addEventListener('click', () => { gcState.brand = ''; gcState.limit = pageSize; applyGiftFilters(); });
        resetBtn?.addEventListener('click', () => { gcState = { cat: 'all', brand: '', q: '', sort: 'popular', limit: pageSize }; if (searchIn) searchIn.value = ''; applyGiftFilters(); });
        applyGiftFilters();
    }

    // 20. Gift Card Detail Page (app/gift-card.php): Denomination, Qty & Send-as-Gift
    const gcDetail = document.querySelector('[data-gc-detail]');
    if (gcDetail) {
        const discount = parseFloat(gcDetail.dataset.discount || '0');
        const pName = gcDetail.dataset.name || 'Gift Card';
        const denomBtns = Array.from(gcDetail.querySelectorAll('[data-gcd-denom]'));
        const customIn = gcDetail.querySelector('[data-gcd-custom]');
        const qtySel = gcDetail.querySelector('[data-gcd-qty]');
        const sendToSel = gcDetail.querySelector('[data-gcd-send-to]');
        const giftFields = gcDetail.querySelector('[data-gcd-gift-fields]');
        const totalEl = gcDetail.querySelector('[data-gcd-total]');
        const cardValEl = gcDetail.querySelector('[data-gcd-card-val]');
        const feedbackEl = gcDetail.querySelector('[data-gcd-feedback]');

        let val = parseFloat(denomBtns[0]?.dataset.gcdDenom || '10');
        const syncTotal = () => {
            const qty = parseInt(qtySel?.value || '1', 10) || 1;
            const total = val * (1 - discount / 100) * qty;
            if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;
            if (cardValEl) cardValEl.textContent = `$${Math.round(val)}`;
        };

        denomBtns.forEach((b) => b.addEventListener('click', () => {
            val = parseFloat(b.dataset.gcdDenom || '10');
            if (customIn) customIn.value = '';
            denomBtns.forEach((x) => {
                const on = x === b;
                x.className = on
                    ? 'cursor-pointer rounded-2xl border border-[#1D1B2E] bg-[#1D1B2E] py-3 text-sm font-bold text-white shadow-xs transition'
                    : 'cursor-pointer rounded-2xl border border-slate-200 bg-[#F9F9FA] py-3 text-sm font-bold text-dark transition hover:border-[#1D1B2E]/40 hover:bg-white';
            });
            syncTotal();
        }));

        customIn?.addEventListener('input', () => {
            const v = parseFloat(customIn.value);
            if (!Number.isNaN(v) && v > 0) {
                val = v;
                denomBtns.forEach((x) => {
                    x.className = 'cursor-pointer rounded-2xl border border-slate-200 bg-[#F9F9FA] py-3 text-sm font-bold text-dark transition hover:border-[#1D1B2E]/40 hover:bg-white';
                });
                syncTotal();
            }
        });

        qtySel?.addEventListener('change', syncTotal);
        sendToSel?.addEventListener('change', () => {
            giftFields?.classList.toggle('hidden', sendToSel.value !== 'gift');
        });

        const flash = (label) => {
            if (!feedbackEl) return;
            feedbackEl.classList.remove('hidden');
            feedbackEl.textContent = `${label}: ${pName} (${totalEl?.textContent || ''}) ready for checkout.`;
        };
        gcDetail.querySelector('[data-gcd-buy]')?.addEventListener('click', () => flash('Proceeding with'));
        gcDetail.querySelector('[data-gcd-cart]')?.addEventListener('click', () => flash('Added to cart'));
    }

    // 21. Travel Page (app/travel.php): Flights / Hotels Tabs & Search Preview
    const travelPage = document.querySelector('[data-travel-page]');
    if (travelPage) {
        const tabs = Array.from(travelPage.querySelectorAll('[data-tr-tab]'));
        const panels = Array.from(travelPage.querySelectorAll('[data-tr-panel]'));
        const feedback = travelPage.querySelector('[data-tr-feedback]');

        const setTravelTab = (name) => {
            tabs.forEach((t) => {
                const on = t.dataset.trTab === name;
                t.className = on
                    ? 'inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#0B1F5C] px-5 py-2 text-xs font-semibold text-white shadow-xs transition sm:text-sm'
                    : 'inline-flex cursor-pointer items-center gap-1.5 rounded-full px-5 py-2 text-xs font-semibold text-soft transition hover:text-dark sm:text-sm';
            });
            panels.forEach((p) => p.classList.toggle('hidden', p.dataset.trPanel !== name));
            if (feedback) feedback.classList.add('hidden');
        };

        tabs.forEach((t) => t.addEventListener('click', () => setTravelTab(t.dataset.trTab || 'flights')));

        // Flights Round trip / One way toggle + airport swap button
        const tripBtns = Array.from(travelPage.querySelectorAll('[data-tr-trip]'));
        const returnWrap = travelPage.querySelector('[data-tr-return-wrap]');
        const swapBtn = travelPage.querySelector('[data-tr-swap]');
        tripBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.trTrip || 'round';
                tripBtns.forEach((b) => {
                    const on = b.dataset.trTrip === mode;
                    b.classList.toggle('text-[#2F5BFF]', on);
                    b.classList.toggle('border-[#2F5BFF]', on);
                    b.classList.toggle('font-semibold', on);
                    b.classList.toggle('text-slate-500', !on);
                    b.classList.toggle('border-transparent', !on);
                    b.classList.toggle('font-medium', !on);
                });
                if (returnWrap) returnWrap.classList.toggle('opacity-40', mode === 'oneway');
                const returnInput = returnWrap?.querySelector('input');
                if (returnInput) returnInput.disabled = (mode === 'oneway');
            });
        });
        swapBtn?.addEventListener('click', () => {
            const fromEl = travelPage.querySelector('#tr-from');
            const toEl = travelPage.querySelector('#tr-to');
            if (fromEl && toEl) {
                const tmp = fromEl.value;
                fromEl.value = toEl.value;
                toEl.value = tmp;
            }
        });

        // Segmented pill switcher for cabin class (flights) / property type (hotels)
        const cabinBtns = Array.from(travelPage.querySelectorAll('[data-tr-cabin]'));
        const cabinInput = travelPage.querySelector('#tr-cabin');
        cabinBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const val = btn.dataset.trCabin || '';
                if (cabinInput) cabinInput.value = val;
                cabinBtns.forEach((b) => {
                    const on = b.dataset.trCabin === val;
                    b.className = on
                        ? 'cursor-pointer rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-dark shadow-2xs transition'
                        : 'cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:text-dark';
                });
            });
        });

        // Pre-fill search bar when clicking a popular destination / stay card
        travelPage.querySelectorAll('[data-tr-fill-dest]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const toEl = travelPage.querySelector('#tr-to');
                if (toEl) toEl.value = btn.dataset.trFillDest || '';
                travelPage.querySelector('[data-tr-panel="flights"]')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
        travelPage.querySelectorAll('[data-tr-fill-city]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const cityEl = travelPage.querySelector('#tr-city');
                if (cityEl) cityEl.value = btn.dataset.trFillCity || '';
                travelPage.querySelector('[data-tr-panel="hotels"]')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        // Instant no-results modal helpers (avoids redirecting users to an empty page)
        const openTravelModal = (kind, title, body) => {
            const modal = document.querySelector(`[data-tr-modal="${kind}"]`);
            if (!modal) return false;
            const titleEl = modal.querySelector('[data-tr-modal-title]');
            const bodyEl = modal.querySelector('[data-tr-modal-body]');
            if (titleEl && title) titleEl.textContent = title;
            if (bodyEl && body) bodyEl.textContent = body;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return true;
        };
        document.querySelectorAll('[data-tr-modal]').forEach((modal) => {
            modal.querySelectorAll('[data-tr-modal-close]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            });
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-tr-modal].flex').forEach((m) => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
            }
        });

        const validRoutes = new Set(['LHR-JFK', 'LHR-DXB', 'LOS-LHR', 'JFK-CDG']);
        const validCities = new Set(['paris', 'dubai', 'london', 'new york']);

        panels.forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (form.dataset.trPanel === 'flights') {
                    const from = (travelPage.querySelector('#tr-from')?.value || 'LHR').toUpperCase();
                    const to = (travelPage.querySelector('#tr-to')?.value || 'DXB').toUpperCase();
                    const depart = travelPage.querySelector('#tr-depart')?.value || '2027-01-12';
                    const seats = travelPage.querySelector('#tr-seats')?.value || '1';
                    const cabin = travelPage.querySelector('#tr-cabin')?.value || 'Economy';
                    if (from === to) {
                        if (openTravelModal('flights', 'Choose two different airports', `Departure and arrival are both set to ${from}. Pick another destination airport to view flights.`)) return;
                    }
                    if (!validRoutes.has(`${from}-${to}`)) {
                        if (openTravelModal('flights', `No flights for ${from} to ${to}`, 'We do not have available seats for that route yet. Pick one of our live routes below.')) return;
                    }
                    window.location.href = `flight-results.php?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&depart=${encodeURIComponent(depart)}&seats=${encodeURIComponent(seats)}&cabin=${encodeURIComponent(cabin)}`;
                } else {
                    const city = travelPage.querySelector('#tr-city')?.value || 'Paris';
                    const checkin = travelPage.querySelector('#tr-checkin')?.value || '2027-01-05';
                    const checkout = travelPage.querySelector('#tr-checkout')?.value || '2027-01-08';
                    const rooms = travelPage.querySelector('#tr-rooms')?.value || '1';
                    const guests = travelPage.querySelector('#tr-guests')?.value || '2';
                    if (!validCities.has(city.trim().toLowerCase())) {
                        if (openTravelModal('hotels', `No stays in ${city}`, 'We do not have available properties in that city yet. Explore one of our destinations below.')) return;
                    }
                    window.location.href = `hotel-results.php?city=${encodeURIComponent(city)}&checkin=${encodeURIComponent(checkin)}&checkout=${encodeURIComponent(checkout)}&rooms=${encodeURIComponent(rooms)}&guests=${encodeURIComponent(guests)}`;
                }
            });
        });
    }

    // 22. Mobile Carousel Dots (syncs horizontal scroll rows with indicator dots)
    document.querySelectorAll('[data-carousel-track]').forEach((track) => {
        const key = track.dataset.carouselTrack;
        const dotsWrap = document.querySelector(`[data-carousel-dots="${key}"]`);
        if (!dotsWrap) return;
        const dots = Array.from(dotsWrap.querySelectorAll('[data-dot-idx]'));
        const slides = Array.from(track.children);

        const setActiveDot = (activeIdx) => {
            dots.forEach((d, i) => {
                const on = i === activeIdx;
                d.className = on
                    ? 'h-2 w-6 cursor-pointer rounded-full bg-brand-orange transition-all duration-300'
                    : 'h-2 w-2 cursor-pointer rounded-full bg-slate-300 transition-all duration-300';
            });
        };

        let raf = 0;
        track.addEventListener('scroll', () => {
            if (raf) return;
            raf = requestAnimationFrame(() => {
                raf = 0;
                const center = track.scrollLeft + track.clientWidth / 2;
                let best = 0;
                let bestDist = Infinity;
                slides.forEach((el, i) => {
                    const elCenter = el.offsetLeft + el.offsetWidth / 2;
                    const dist = Math.abs(elCenter - center);
                    if (dist < bestDist) { bestDist = dist; best = i; }
                });
                setActiveDot(best);
            });
        }, { passive: true });

        dots.forEach((d) => {
            d.addEventListener('click', () => {
                const idx = parseInt(d.dataset.dotIdx || '0', 10);
                slides[idx]?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            });
        });
    });

    // 23. Flight Results (app/flight-results.php): Date Strip & Stops Filter
    const flightResults = document.querySelector('[data-flight-results]');
    if (flightResults) {
        const baseFare = parseFloat(flightResults.dataset.baseFare || '385');
        const dateBtns = Array.from(flightResults.querySelectorAll('[data-fr-date]'));
        const filterBtns = Array.from(flightResults.querySelectorAll('[data-fr-filter]'));
        const offers = Array.from(flightResults.querySelectorAll('[data-fr-offer]'));
        const listEl = flightResults.querySelector('[data-fr-list]');
        const emptyEl = flightResults.querySelector('[data-fr-empty]');
        const resetBtn = flightResults.querySelector('[data-fr-reset]');

        dateBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const dayPrice = parseFloat(btn.dataset.frDate || String(baseFare));
                const diff = dayPrice - baseFare;
                dateBtns.forEach((b) => {
                    const on = b === btn;
                    b.className = on
                        ? 'flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-[#2F5BFF] bg-[#2F5BFF] px-2 py-3 text-center text-white shadow-[0_12px_28px_-10px_rgba(47,91,255,0.55)] transition'
                        : 'flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white/95 px-2 py-3 text-center text-dark transition hover:border-[#2F5BFF]/50';
                    const spans = b.querySelectorAll('span');
                    if (spans[0]) spans[0].className = `text-[11px] font-medium ${on ? 'text-white/80' : 'text-slate-400'}`;
                    if (spans[2]) spans[2].className = `mt-1 text-xs font-semibold ${on ? 'text-white' : 'text-dark'}`;
                });
                offers.forEach((o) => {
                    const p = Math.round(parseFloat(o.dataset.basePrice || '0') + diff);
                    const priceEl = o.querySelector('[data-fr-price]');
                    if (priceEl) priceEl.textContent = `$${p}`;
                });
            });
        });

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.frFilter || 'all';
                filterBtns.forEach((b) => {
                    const on = b === btn;
                    b.className = on
                        ? 'cursor-pointer rounded-full bg-dark px-3.5 py-1.5 text-xs font-semibold text-white transition'
                        : 'cursor-pointer rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-dark';
                });
                let visible = 0;
                offers.forEach((o) => {
                    const stops = parseInt(o.dataset.stops || '0', 10);
                    const hide = mode === 'direct' && stops > 0;
                    o.classList.toggle('hidden', hide);
                    if (!hide) visible++;
                });
                if (listEl) listEl.classList.toggle('hidden', visible === 0);
                if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
            });
        });

        resetBtn?.addEventListener('click', () => {
            filterBtns[0]?.click();
        });
    }

    // 24. Flight Booking Details (app/flight-booking.php): Seat Toggle & Price Summary
    const flightBooking = document.querySelector('[data-flight-booking]');
    if (flightBooking) {
        const adultTotal = parseFloat(flightBooking.dataset.adultTotal || '0');
        const taxes = parseFloat(flightBooking.dataset.taxes || '0');
        const seatFee = parseFloat(flightBooking.dataset.seatFee || '0');
        const seatToggle = flightBooking.querySelector('[data-fb-seat-toggle]');
        const seatRow = flightBooking.querySelector('[data-fb-seat-row]');
        const seatLabel = flightBooking.querySelector('[data-fb-seat-label]');
        const totalEl = flightBooking.querySelector('[data-fb-grand-total]');
        const feedback = flightBooking.querySelector('[data-fb-feedback]');

        seatToggle?.addEventListener('change', () => {
            const on = seatToggle.checked;
            const total = adultTotal + taxes + (on ? seatFee : 0);
            if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;
            if (seatRow) seatRow.classList.toggle('hidden', !on);
            if (seatLabel) seatLabel.textContent = on ? '18A' : 'Auto';
        });

        flightBooking.querySelector('[data-fb-form]')?.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!feedback) return;
            feedback.textContent = 'Passenger details saved. Checkout payment connects once live airline booking keys are enabled.';
            feedback.classList.remove('hidden');
        });
    }

    // 25. Hotel Results & Booking (app/hotel-results.php & app/hotel-booking.php)
    const hotelResults = document.querySelector('[data-hotel-results]');
    if (hotelResults) {
        const filterBtns = Array.from(hotelResults.querySelectorAll('[data-hr-filter]'));
        const cards = Array.from(hotelResults.querySelectorAll('[data-hr-card]'));
        const listEl = hotelResults.querySelector('[data-hr-list]');
        const emptyEl = hotelResults.querySelector('[data-hr-empty]');
        const resetBtn = hotelResults.querySelector('[data-hr-reset]');
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.hrFilter || 'all';
                filterBtns.forEach((b) => {
                    const on = b === btn;
                    b.className = on
                        ? 'cursor-pointer rounded-full bg-dark px-4 py-1.5 text-xs font-semibold text-white transition'
                        : 'cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-dark';
                });
                let visible = 0;
                cards.forEach((c) => {
                    const ok = mode === 'all'
                        || (mode === 'free_cancel' && c.dataset.freeCancel === '1')
                        || (mode === 'breakfast' && c.dataset.breakfast === '1');
                    c.classList.toggle('hidden', !ok);
                    if (ok) visible++;
                });
                if (listEl) listEl.classList.toggle('hidden', visible === 0);
                if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
            });
        });
        resetBtn?.addEventListener('click', () => {
            filterBtns[0]?.click();
        });
    }
    const hotelBooking = document.querySelector('[data-hotel-booking]');
    if (hotelBooking) {
        const feedback = hotelBooking.querySelector('[data-hb-feedback]');
        hotelBooking.querySelector('[data-hb-form]')?.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!feedback) return;
            feedback.textContent = 'Guest details saved. Checkout payment connects once live hotel inventory keys are enabled.';
            feedback.classList.remove('hidden');
        });
    }

    // 26. Bills Payment Tool (app/bills.php): Dynamic Providers, Account Verify & Live Receipt
    const billsTool = document.querySelector('[data-bills-tool]');
    if (billsTool) {
        const billers = {
            electricity: {
                NG: ['Ikeja Electric (IKEDC)', 'Eko Electric (EKEDC)', 'Abuja Electric (AEDC)'],
                GH: ['ECG Prepaid (Ghana)', 'NEDCo Power'],
                KE: ['Kenya Power (KPLC Prepaid)', 'KPLC Postpaid'],
                ZA: ['Eskom Prepaid', 'City Power Johannesburg'],
            },
            'cable-tv': {
                NG: ['DStv Nigeria', 'GOtv Nigeria', 'StarTimes'],
                GH: ['DStv Ghana', 'GOtv Ghana'],
                KE: ['DStv Kenya', 'Zuku TV'],
                ZA: ['DStv South Africa', 'OpenView'],
            },
            internet: {
                NG: ['Spectranet 4G', 'FiberOne Broadband', 'Smile Communications'],
                GH: ['Telecel Broadband', 'MTN Fibre'],
                KE: ['Safaricom Home Fibre', 'Zuku Fibre'],
                ZA: ['Rain 5G', 'Vumatel Fibre'],
            },
            water: {
                NG: ['Lagos Water Corporation', 'Abuja Water Board'],
                GH: ['Ghana Water Limited'],
                KE: ['Nairobi Water (NCWSC)'],
                ZA: ['Johannesburg Water', 'Cape Town Water'],
            },
            other: {
                NG: ['Remita Government Bill', 'LASG Tax'],
                GH: ['Ghana.GOV Payment'],
                KE: ['eCitizen Kenya'],
                ZA: ['Municipal Services'],
            },
        };
        const packages = {
            'cable-tv': [['Basic Plan', 12], ['Family Bundle', 22], ['Premium HD', 38]],
            internet: [['Home 10 Mbps', 25], ['Fibre 30 Mbps', 42], ['Unlimited 100 Mbps', 65]],
        };
        const idLabels = {
            electricity: '4. Meter number',
            'cable-tv': '4. Smartcard number',
            internet: '4. Account ID',
            water: '4. Account number',
            other: '4. Reference number',
        };

        const catSel = billsTool.querySelector('[data-bl-cat]');
        const ctSel = billsTool.querySelector('[data-bl-country]');
        const provSel = billsTool.querySelector('[data-bl-provider]');
        const catPills = Array.from(billsTool.querySelectorAll('[data-bl-cat-pill]'));
        const refLabel = billsTool.querySelector('[data-bl-ref-label]');
        const refIn = billsTool.querySelector('[data-bl-ref]');
        const verifyBtn = billsTool.querySelector('[data-bl-verify]');
        const verifyOut = billsTool.querySelector('[data-bl-verify-out]');
        const pkgWrap = billsTool.querySelector('[data-bl-pkg-wrap]');
        const pkgSel = billsTool.querySelector('[data-bl-pkg]');
        const amtWrap = billsTool.querySelector('[data-bl-amt-wrap]');
        const amtIn = billsTool.querySelector('[data-bl-amt]');
        const sumProv = billsTool.querySelector('[data-bl-sum-provider]');
        const sumRef = billsTool.querySelector('[data-bl-sum-ref]');
        const sumAmt = billsTool.querySelector('[data-bl-sum-amt]');
        const sumFee = billsTool.querySelector('[data-bl-sum-fee]');
        const sumTotal = billsTool.querySelector('[data-bl-sum-total]');
        const payBtn = billsTool.querySelector('[data-bl-pay]');
        const feedback = billsTool.querySelector('[data-bl-feedback]');
        const FEE = 0.50;

        const updateSummary = () => {
            const cat = catSel?.value || 'electricity';
            const isPkg = cat === 'cable-tv' || cat === 'internet';
            const amt = isPkg ? parseFloat(pkgSel?.value || '0') : Math.max(0, parseFloat(amtIn?.value || '0'));
            if (sumProv) sumProv.textContent = provSel?.value || '-';
            if (sumAmt) sumAmt.textContent = `$${amt.toFixed(2)}`;
            if (sumFee) sumFee.textContent = `$${FEE.toFixed(2)}`;
            if (sumTotal) sumTotal.textContent = `$${(amt + FEE).toFixed(2)}`;
        };

        const syncProviders = () => {
            const cat = catSel?.value || 'electricity';
            const ct = ctSel?.value || 'NG';
            const list = billers[cat]?.[ct] || ['Local Provider'];
            if (provSel) {
                provSel.innerHTML = list.map((name) => `<option value="${name}">${name}</option>`).join('');
            }
            if (refLabel) refLabel.textContent = idLabels[cat] || '4. Account number';
            catPills.forEach((p) => {
                const on = p.dataset.blCatPill === cat;
                p.className = on
                    ? 'inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#3A0F1C] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition sm:text-sm'
                    : 'inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-white/90 px-4 py-2.5 text-xs font-semibold text-[#3A0F1C] ring-1 ring-[#3A0F1C]/10 transition hover:bg-white sm:text-sm';
            });
            const isPkg = cat === 'cable-tv' || cat === 'internet';
            pkgWrap?.classList.toggle('hidden', !isPkg);
            amtWrap?.classList.toggle('hidden', isPkg);
            if (isPkg && pkgSel) {
                pkgSel.innerHTML = (packages[cat] || []).map(([n, p]) => `<option value="${p}">${n} ($${p.toFixed(2)})</option>`).join('');
            }
            if (verifyOut) verifyOut.classList.add('hidden');
            if (sumRef) sumRef.textContent = 'Not verified';
            updateSummary();
        };

        catPills.forEach((p) => p.addEventListener('click', () => {
            if (catSel) catSel.value = p.dataset.blCatPill || 'electricity';
            syncProviders();
        }));
        catSel?.addEventListener('change', syncProviders);
        ctSel?.addEventListener('change', syncProviders);
        provSel?.addEventListener('change', updateSummary);
        pkgSel?.addEventListener('change', updateSummary);
        amtIn?.addEventListener('input', updateSummary);
        billsTool.querySelectorAll('[data-bl-preset]').forEach((b) => {
            b.addEventListener('click', () => {
                if (amtIn) amtIn.value = b.dataset.blPreset || '25';
                updateSummary();
            });
        });
        verifyBtn?.addEventListener('click', () => {
            const val = (refIn?.value || '').trim();
            if (!verifyOut) return;
            if (val.length < 6) {
                verifyOut.className = 'mt-2.5 rounded-xl bg-amber-50 px-4 py-2.5 text-xs font-semibold text-amber-800';
                verifyOut.textContent = 'Enter at least 6 digits to verify with the biller.';
                return;
            }
            verifyOut.className = 'mt-2.5 rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800';
            verifyOut.textContent = `Account verified: Demo Household (${val}) via ${provSel?.value || 'Biller'}`;
            if (sumRef) sumRef.textContent = val;
        });
        payBtn?.addEventListener('click', () => {
            if (!feedback) return;
            feedback.textContent = `${provSel?.value || 'Bill'} (${sumTotal?.textContent || ''}) queued. Live biller API completes payment & issues token.`;
            feedback.classList.remove('hidden');
        });
        syncProviders();
    }

    // 27. Favourites Page (app/favourites.php)
    const favPage = document.querySelector('[data-favourites-page]');
    if (favPage) {
        const grid = favPage.querySelector('[data-fav-grid]');
        const emptyEl = favPage.querySelector('[data-fav-empty]');
        const clearBtn = favPage.querySelector('[data-fav-clear]');

        const renderFavs = () => {
            const list = readStore(WISH_KEY).map(enrichFromCatalog);
            if (emptyEl) emptyEl.classList.toggle('hidden', list.length > 0);
            if (grid) grid.classList.toggle('hidden', list.length === 0);
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', list.length === 0);
                clearBtn.classList.toggle('inline-flex', list.length > 0);
            }
            if (!grid) return;
            grid.innerHTML = '';

            list.forEach((item) => {
                const aliasSlug = (window.NV_CATALOG?.[item.slug] && !document.querySelector(`template[data-fav-tpl="${CSS.escape(item.slug)}"]`))
                    ? ({
                        'gameforge-pc-wallet': 'steam-pc-wallet',
                        'playvault-console-credit': 'playstation-console-credit',
                        'legends-arena-gems': 'roblox-digital-credit',
                        'streamwave-premium': 'spotify-premium',
                        'secureshield-vpn': 'nordvpn-1-year',
                        'docflow-office-suite': 'notion-plus-1-year',
                    }[item.slug] || item.slug)
                    : item.slug;
                const tpl = document.querySelector(`template[data-fav-tpl="${CSS.escape(aliasSlug)}"]`);
                if (tpl) {
                    const frag = tpl.content.cloneNode(true);
                    const rootEl = frag.firstElementChild;
                    if (rootEl) {
                        rootEl.removeAttribute('data-aos');
                        rootEl.removeAttribute('data-aos-delay');
                        rootEl.classList.remove('aos-init', 'aos-animate');
                    }

                    // Update Details -> View (single line, compact)
                    frag.querySelectorAll('a[href]').forEach((a) => {
                        const txt = a.textContent.trim();
                        if (/^details$/i.test(txt)) {
                            const span = a.querySelector('span');
                            if (span) span.textContent = 'View';
                            else a.textContent = 'View';
                            a.classList.add('whitespace-nowrap', 'shrink-0');
                            a.parentElement?.classList.remove('grid', 'grid-cols-2');
                            a.parentElement?.classList.add('flex', 'items-center', 'gap-2');
                        }
                    });

                    // Update Add -> Move to Cart (single line, flex-1)
                    const addBtn = frag.querySelector('[data-add-cart]');
                    if (addBtn) {
                        addBtn.removeAttribute('data-add-cart');
                        addBtn.setAttribute('data-fav-move', item.slug);
                        addBtn.classList.add('whitespace-nowrap', 'flex-1');
                        const span = addBtn.querySelector('span');
                        if (span) span.textContent = 'Move to Cart';
                        else addBtn.textContent = 'Move to Cart';
                    } else {
                        const cmpInput = frag.querySelector('input[data-compare]');
                        const cmpLabel = cmpInput?.closest('label');
                        if (cmpLabel) {
                            const moveBtn = document.createElement('button');
                            moveBtn.type = 'button';
                            moveBtn.setAttribute('data-fav-move', item.slug);
                            moveBtn.className = 'inline-flex flex-1 whitespace-nowrap cursor-pointer items-center justify-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-dark transition-all duration-300 hover:border-royal/40 hover:bg-slate-50 hover:text-royal';
                            moveBtn.textContent = 'Move to Cart';
                            cmpLabel.replaceWith(moveBtn);
                        }
                    }

                    grid.appendChild(frag);
                    return;
                }

                // Fallback for items not in catalog templates
                const c1 = item.c1 || '#081F5C';
                const c2 = item.c2 || '#2563FF';
                const cardHtml = `
                <article class="group flex flex-col justify-between overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-[0_10px_28px_-14px_rgba(8,31,92,0.14)]">
                    <div>
                        <div class="relative flex h-32 items-center justify-center overflow-hidden px-5" style="background: linear-gradient(135deg, ${escHtml(c1)} 0%, ${escHtml(c2)} 100%);">
                            <span class="absolute top-3 left-3 rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-md">${escHtml(item.label || item.cat || 'saved')}</span>
                            <button type="button" data-wish="${escHtml(item.slug)}" aria-label="Remove favourite" class="absolute top-3 right-3 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/90 text-rose-500 shadow-sm transition hover:bg-rose-500 hover:text-white">
                                <i class="ri-heart-3-fill text-sm leading-none"></i>
                            </button>
                            <i class="${fallbackCatIcon(item.cat)} text-3xl text-white/90"></i>
                        </div>
                        <div class="p-5 pb-3">
                            <h2 class="font-heading text-base font-bold text-dark">${escHtml(item.name || item.slug)}</h2>
                            ${item.price > 0 ? `<p class="mt-2 font-heading text-xl font-bold text-royal">$${Number(item.price).toFixed(2)}</p>` : ''}
                        </div>
                    </div>
                    <div class="flex items-center gap-2 px-5 pb-5 pt-2">
                        <button type="button" data-fav-move="${escHtml(item.slug)}" class="flex-1 cursor-pointer rounded-full bg-dark px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-orange">Move to Cart</button>
                        <a href="${escHtml(item.href || '#')}" class="rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-dark transition hover:bg-slate-50">View</a>
                    </div>
                </article>`;
                grid.insertAdjacentHTML('beforeend', cardHtml);
            });

            hydrateHeartIcons();
            grid.querySelectorAll('[data-fav-move]').forEach((b) => {
                b.addEventListener('click', () => {
                    const slug = b.dataset.favMove || '';
                    const rawItem = readStore(WISH_KEY).find((i) => i.slug === slug);
                    const item = rawItem ? enrichFromCatalog(rawItem) : enrichFromCatalog({ slug });
                    if (item) addToCart(item, 1);
                    const span = b.querySelector('span');
                    if (span) span.textContent = 'Added to cart';
                    else b.textContent = 'Added to cart';
                    setTimeout(() => {
                        if (span) span.textContent = 'Move to Cart';
                        else b.textContent = 'Move to Cart';
                    }, 1200);
                });
            });
        };
        window.__renderFavs = renderFavs;
        clearBtn?.addEventListener('click', () => { writeStore(WISH_KEY, []); renderFavs(); syncNavBadges(); });
        renderFavs();
    }

    // 28. Cart Page (app/cart.php)
    const cartPage = document.querySelector('[data-cart-page]');
    if (cartPage) {
        const layoutEl = cartPage.querySelector('[data-cart-layout]');
        const itemsEl = cartPage.querySelector('[data-cart-items]');
        const emptyEl = cartPage.querySelector('[data-cart-empty]');
        const promoForm = cartPage.querySelector('[data-cart-promo-form]');
        const promoIn = cartPage.querySelector('[data-cart-promo-input]');
        const promoMsg = cartPage.querySelector('[data-cart-promo-msg]');
        const rewardCb = cartPage.querySelector('[data-cart-reward]');
        const subEl = cartPage.querySelector('[data-cart-subtotal]');
        const discRow = cartPage.querySelector('[data-cart-discount-row]');
        const discEl = cartPage.querySelector('[data-cart-discount]');
        const rewRow = cartPage.querySelector('[data-cart-reward-row]');
        const rewAmtEl = cartPage.querySelector('[data-cart-reward-amt]');
        const totalEl = cartPage.querySelector('[data-cart-total]');
        const feedback = cartPage.querySelector('[data-cart-feedback]');
        let promoRate = 0;

        const renderCart = () => {
            const cart = readStore(CART_KEY);
            const has = cart.length > 0;
            layoutEl?.classList.toggle('hidden', !has);
            emptyEl?.classList.toggle('hidden', has);
            if (!has) return;

            if (itemsEl) {
                itemsEl.innerHTML = cart.map((rawItem) => {
                    const item = enrichFromCatalog(rawItem);
                    const qty = parseInt(item.qty, 10) || 1;
                    const price = parseFloat(item.price || '0') || 0;
                    const titleHref = item.href && item.href !== '#' ? item.href : '';
                    return `
                        <article class="flex flex-col justify-between gap-4 rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_8px_24px_-14px_rgba(8,31,92,0.08)] sm:flex-row sm:items-center">
                            <div class="flex items-center gap-4 min-w-0">
                                ${renderBrandTile(item, 'h-13 w-13 rounded-2xl p-2', 'h-7 w-7 object-contain')}
                                <div class="min-w-0">
                                    <span class="rounded-full bg-[#F5F6F9] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-soft">${escHtml(item.label || item.cat || 'item')}</span>
                                    <h2 class="mt-1.5 font-heading text-base font-bold text-dark truncate">
                                        ${titleHref ? `<a href="${escHtml(titleHref)}" class="transition hover:text-royal">${escHtml(item.name || item.slug)}</a>` : escHtml(item.name || item.slug)}
                                    </h2>
                                    <p class="mt-0.5 text-xs text-soft">$${price.toFixed(2)} each${item.sub ? ` &middot; ${escHtml(item.sub)}` : ''}</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 shrink-0">
                                <div class="inline-flex items-center rounded-full border border-slate-200 bg-[#F9F9FA] p-1">
                                    <button type="button" data-c-dec="${item.slug}" aria-label="Decrease quantity" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-dark hover:bg-white">-</button>
                                    <span class="min-w-8 text-center text-sm font-bold text-dark">${qty}</span>
                                    <button type="button" data-c-inc="${item.slug}" aria-label="Increase quantity" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-dark hover:bg-white">+</button>
                                </div>
                                <strong class="min-w-16 text-right font-heading text-lg font-bold text-dark">$${(price * qty).toFixed(2)}</strong>
                                <button type="button" data-c-del="${item.slug}" aria-label="Remove item" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-rose-50 hover:text-rose-500">
                                    <i class="ri-delete-bin-line text-sm"></i>
                                </button>
                            </div>
                        </article>
                    `;
                }).join('');

                itemsEl.querySelectorAll('[data-c-inc]').forEach((b) => b.addEventListener('click', () => {
                    const list = readStore(CART_KEY);
                    const it = list.find((x) => x.slug === b.dataset.cInc);
                    if (it) it.qty = (parseInt(it.qty, 10) || 1) + 1;
                    writeStore(CART_KEY, list); renderCart(); syncNavBadges();
                }));
                itemsEl.querySelectorAll('[data-c-dec]').forEach((b) => b.addEventListener('click', () => {
                    let list = readStore(CART_KEY);
                    const it = list.find((x) => x.slug === b.dataset.cDec);
                    if (it) {
                        const n = (parseInt(it.qty, 10) || 1) - 1;
                        if (n <= 0) list = list.filter((x) => x.slug !== b.dataset.cDec);
                        else it.qty = n;
                    }
                    writeStore(CART_KEY, list); renderCart(); syncNavBadges();
                }));
                itemsEl.querySelectorAll('[data-c-del]').forEach((b) => b.addEventListener('click', () => {
                    writeStore(CART_KEY, readStore(CART_KEY).filter((x) => x.slug !== b.dataset.cDel));
                    renderCart(); syncNavBadges();
                }));
            }

            const subtotal = cart.reduce((s, i) => s + (parseFloat(i.price || '0') || 0) * (parseInt(i.qty, 10) || 1), 0);
            const disc = subtotal * promoRate;
            const rew = rewardCb?.checked ? Math.min(2, Math.max(0, subtotal - disc)) : 0;
            const total = Math.max(0, subtotal - disc - rew);
            if (subEl) subEl.textContent = `$${subtotal.toFixed(2)}`;
            discRow?.classList.toggle('hidden', disc <= 0);
            discRow?.classList.toggle('flex', disc > 0);
            if (discEl) discEl.textContent = `-$${disc.toFixed(2)}`;
            rewRow?.classList.toggle('hidden', rew <= 0);
            rewRow?.classList.toggle('flex', rew > 0);
            if (rewAmtEl) rewAmtEl.textContent = `-$${rew.toFixed(2)}`;
            if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;
        };

        promoForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const code = (promoIn?.value || '').trim().toUpperCase();
            if (!promoMsg) return;
            if (code === 'NESVRA10') {
                promoRate = 0.1;
                promoMsg.className = 'mt-2 text-xs font-semibold text-emerald-700';
                promoMsg.textContent = 'Promo applied: 10% off your order.';
            } else {
                promoRate = 0;
                promoMsg.className = 'mt-2 text-xs font-semibold text-amber-700';
                promoMsg.textContent = 'Code not recognized. Try NESVRA10.';
            }
            renderCart();
        });
        rewardCb?.addEventListener('change', renderCart);
        cartPage.querySelector('[data-cart-checkout]')?.addEventListener('click', () => {
            if (!feedback) return;
            feedback.textContent = 'Order summary ready. Payment connects once live checkout keys are enabled.';
            feedback.classList.remove('hidden');
        });
        renderCart();
    }

    // 29. Developer Portal (app/developers.php): Topics, Endpoint Filter, SDK Tabs & Live Sandbox
    const devPortal = document.querySelector('[data-dev-portal]');
    if (devPortal) {
        const tabs = Array.from(devPortal.querySelectorAll('[data-dev-tab]'));
        const panels = Array.from(devPortal.querySelectorAll('[data-dev-panel]'));

        const setDevDoc = (slug) => {
            tabs.forEach((b) => {
                const on = b.dataset.devTab === slug;
                b.className = on
                    ? '-ml-px flex w-full cursor-pointer items-center border-l-2 border-[#2F5BFF] py-1.5 pl-3.5 pr-2 text-left text-[13.5px] font-medium text-[#2F5BFF] transition'
                    : '-ml-px flex w-full cursor-pointer items-center border-l-2 border-transparent py-1.5 pl-3.5 pr-2 text-left text-[13.5px] text-[#4B5563] transition hover:border-slate-300 hover:text-[#111827]';
            });
            panels.forEach((p) => p.classList.toggle('hidden', p.dataset.devPanel !== slug));
            const url = new URL(window.location.href);
            url.searchParams.set('doc', slug);
            window.history.replaceState({}, '', url.toString());

            // Sync right-hand "On this page" TOC
            const tocEl = devPortal.querySelector('[data-dev-toc]');
            const activePanel = devPortal.querySelector(`[data-dev-panel="${slug}"]`);
            if (tocEl && activePanel) {
                const heads = Array.from(activePanel.querySelectorAll('section[id][data-toc-label]'));
                if (!heads.length) {
                    const h1 = activePanel.querySelector('h1')?.textContent?.trim() || 'Overview';
                    tocEl.innerHTML = `<li class="-ml-px border-l-2 border-[#2F5BFF] pl-3 font-medium text-[#2F5BFF]">${h1}</li>`;
                } else {
                    tocEl.innerHTML = heads.map((sec, idx) => `
                        <li class="-ml-px border-l-2 ${idx === 0 ? 'border-[#2F5BFF] font-medium text-[#2F5BFF]' : 'border-transparent text-[#6B7280] hover:text-[#111827]'} pl-3">
                            <a href="#${sec.id}">${sec.dataset.tocLabel}</a>
                        </li>
                    `).join('');
                }
            }
            window.scrollTo({ top: 0, behavior: 'auto' });
        };

        // Mobile sidebar toggle
        const sidebarEl = devPortal.querySelector('[data-dev-sidebar]');
        devPortal.querySelector('[data-dev-mobile-toggle]')?.addEventListener('click', () => {
            sidebarEl?.classList.toggle('hidden');
        });

        // Sidebar search + Cmd/Ctrl+K shortcut
        const docSearch = devPortal.querySelector('[data-dev-search]');
        docSearch?.addEventListener('input', () => {
            const q = docSearch.value.trim().toLowerCase();
            devPortal.querySelectorAll('[data-dev-nav-item]').forEach((li) => {
                li.classList.toggle('hidden', Boolean(q) && !(li.dataset.hay || '').includes(q));
            });
        });
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                docSearch?.focus();
            }
        });

        tabs.forEach((b) => b.addEventListener('click', () => {
            setDevDoc(b.dataset.devTab || 'overview');
            if (window.innerWidth < 1024) sidebarEl?.classList.add('hidden');
        }));
        setDevDoc(devPortal.dataset.initialDoc || 'overview');
        devPortal.querySelectorAll('[data-dev-jump]').forEach((b) => b.addEventListener('click', () => {
            setDevDoc(b.dataset.devJump || 'overview');
            devPortal.querySelector('aside')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }));

        // Endpoint filter
        const epIn = devPortal.querySelector('[data-dev-ep-filter]');
        epIn?.addEventListener('input', () => {
            const q = epIn.value.trim().toLowerCase();
            devPortal.querySelectorAll('[data-dev-ep-item]').forEach((el) => {
                el.classList.toggle('hidden', Boolean(q) && !(el.dataset.hay || '').includes(q));
            });
        });

        // Copy buttons
        devPortal.querySelectorAll('[data-copy-target]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.copyTarget || '');
                if (!target) return;
                navigator.clipboard?.writeText(target.textContent || '').catch(() => {});
                const orig = btn.textContent;
                btn.textContent = 'Copied';
                setTimeout(() => { btn.textContent = orig; }, 1200);
            });
        });

        // SDK language tabs
        const sdkTabs = Array.from(devPortal.querySelectorAll('[data-sdk-tab]'));
        const sdkBlocks = Array.from(devPortal.querySelectorAll('[data-sdk-code]'));
        let activeSdk = 'curl';
        sdkTabs.forEach((btn) => btn.addEventListener('click', () => {
            activeSdk = btn.dataset.sdkTab || 'curl';
            sdkTabs.forEach((b) => {
                const on = b === btn;
                b.className = on
                    ? 'cursor-pointer rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-white'
                    : 'cursor-pointer rounded-full px-3.5 py-1 text-xs font-semibold text-slate-400 hover:text-white';
            });
            sdkBlocks.forEach((pre) => pre.classList.toggle('hidden', pre.dataset.sdkCode !== activeSdk));
        }));
        devPortal.querySelector('[data-sdk-copy]')?.addEventListener('click', (e) => {
            const pre = devPortal.querySelector(`[data-sdk-code="${activeSdk}"]`);
            if (pre) navigator.clipboard?.writeText(pre.textContent || '').catch(() => {});
            const btn = e.currentTarget;
            btn.textContent = 'Copied';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1200);
        });

        // Live Sandbox request runner
        const presets = {
            success: {
                method: 'POST', url: 'https://sandbox.api.nesvra.com/v1/orders',
                body: '{\n  "product": "airtime-ng-mtn",\n  "recipient_phone": "+2348031230001",\n  "amount": "10.00",\n  "currency": "USD"\n}',
                status: '201 Created', cls: 'bg-emerald-500/20 text-emerald-300', latency: '48 ms',
                resp: { reference: 'ORD-7Q2K9A', status: 'completed', operator: 'MTN Nigeria', amount: { value: '10.00', currency: 'USD' }, webhook: 'order.completed' },
            },
            failed: {
                method: 'POST', url: 'https://sandbox.api.nesvra.com/v1/orders',
                body: '{\n  "product": "airtime-ng-mtn",\n  "recipient_phone": "+2348031230002",\n  "amount": "10.00",\n  "currency": "USD"\n}',
                status: '422 Failed', cls: 'bg-rose-500/20 text-rose-300', latency: '62 ms',
                resp: { error: { code: 'validation_failed', message: 'Test phone ending 0002 simulates carrier rejection.' } },
            },
            pending: {
                method: 'POST', url: 'https://sandbox.api.nesvra.com/v1/orders',
                body: '{\n  "product": "airtime-ng-mtn",\n  "recipient_phone": "+2348031230003",\n  "amount": "10.00",\n  "currency": "USD"\n}',
                status: '202 Accepted', cls: 'bg-amber-500/20 text-amber-300', latency: '55 ms',
                resp: { reference: 'ORD-3M8P1C', status: 'pending', message: 'Result arrives by webhook in ~60s.' },
            },
            timeout: {
                method: 'POST', url: 'https://sandbox.api.nesvra.com/v1/orders',
                body: '{\n  "product": "airtime-ng-mtn",\n  "recipient_phone": "+2348031230004",\n  "amount": "10.00",\n  "currency": "USD"\n}',
                status: '500 Timeout', cls: 'bg-purple-500/20 text-purple-300', latency: '3002 ms',
                resp: { error: { code: 'provider_timeout', message: 'Outcome unknown. Call GET /v1/orders/{reference} before retrying.' } },
            },
            esim: {
                method: 'GET', url: 'https://sandbox.api.nesvra.com/v1/esim/plans?country=FR',
                body: '// GET request - no body required',
                status: '200 OK', cls: 'bg-sky-500/20 text-sky-300', latency: '31 ms',
                resp: { data: [{ slug: 'france-5gb-15d', name: 'France 5 GB', data_gb: 5, days: 15, price: { amount: '11.00', currency: 'USD' } }], meta: { page: 1, per_page: 20 } },
            },
        };
        let activePreset = 'success';
        const sbMethod = devPortal.querySelector('[data-sb-method]');
        const sbUrl = devPortal.querySelector('[data-sb-url]');
        const sbBody = devPortal.querySelector('[data-sb-body]');
        const sbStatus = devPortal.querySelector('[data-sb-status]');
        const sbLatency = devPortal.querySelector('[data-sb-latency]');
        const sbResp = devPortal.querySelector('[data-sb-response]');
        const sbPresetBtns = Array.from(devPortal.querySelectorAll('[data-sb-preset]'));

        sbPresetBtns.forEach((btn) => btn.addEventListener('click', () => {
            activePreset = btn.dataset.sbPreset || 'success';
            const p = presets[activePreset];
            if (!p) return;
            if (sbMethod) {
                sbMethod.textContent = p.method;
                sbMethod.className = `rounded px-2 py-0.5 font-mono text-[11px] font-bold ${p.method === 'GET' ? 'bg-sky-500/20 text-sky-300' : 'bg-emerald-500/20 text-emerald-300'}`;
            }
            if (sbUrl) sbUrl.textContent = p.url;
            if (sbBody) sbBody.value = p.body;
            if (sbStatus) { sbStatus.textContent = 'Ready'; sbStatus.className = 'rounded-full bg-white/10 px-2.5 py-0.5 font-mono text-[11px] font-bold text-slate-300'; }
            if (sbLatency) sbLatency.textContent = '';
            sbPresetBtns.forEach((b) => {
                b.className = b === btn
                    ? 'cursor-pointer rounded-full bg-brand-orange px-3 py-1 text-xs font-semibold text-white transition'
                    : 'cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-300 transition hover:bg-white/20';
            });
        }));

        devPortal.querySelector('[data-sb-send]')?.addEventListener('click', () => {
            const p = presets[activePreset];
            if (!p || !sbResp || !sbStatus) return;
            sbStatus.textContent = 'Sending...';
            sbStatus.className = 'rounded-full bg-white/10 px-2.5 py-0.5 font-mono text-[11px] font-bold text-slate-300';
            sbResp.textContent = '// Calling sandbox gateway...';
            setTimeout(() => {
                sbStatus.textContent = p.status;
                sbStatus.className = `rounded-full px-2.5 py-0.5 font-mono text-[11px] font-bold ${p.cls}`;
                if (sbLatency) sbLatency.textContent = p.latency;
                sbResp.textContent = JSON.stringify(p.resp, null, 2);
            }, 320);
        });
    }

    // 30. Bulk Airtime CSV Tool (app/bulk-airtime.php)
    const bulkPage = document.querySelector('[data-bulk-airtime]');
    if (bulkPage) {
        const fileIn = bulkPage.querySelector('[data-bk-file]');
        const textIn = bulkPage.querySelector('[data-bk-text]');
        const sampleBtn = bulkPage.querySelector('[data-bk-sample]');
        const tplBtn = bulkPage.querySelector('[data-bk-template]');
        const clearBtn = bulkPage.querySelector('[data-bk-clear]');
        const emptyEl = bulkPage.querySelector('[data-bk-empty]');
        const wrapEl = bulkPage.querySelector('[data-bk-table-wrap]');
        const tbody = bulkPage.querySelector('[data-bk-tbody]');
        const sumRows = bulkPage.querySelector('[data-bk-sum-rows]');
        const sumValid = bulkPage.querySelector('[data-bk-sum-valid]');
        const sumInvalid = bulkPage.querySelector('[data-bk-sum-invalid]');
        const sumTotal = bulkPage.querySelector('[data-bk-sum-total]');
        const submitBtn = bulkPage.querySelector('[data-bk-submit]');
        const feedback = bulkPage.querySelector('[data-bk-feedback]');

        const SAMPLE_CSV = [
            'country,phone,amount',
            'NG,2348031234567,10',
            'GH,233241234567,5',
            'KE,254712345678,8',
            'ZA,27821234567,15',
            'NG,12345,10',
        ].join('\n');

        const parseCsv = () => {
            const raw = (textIn?.value || '').trim();
            if (!raw) {
                emptyEl?.classList.remove('hidden');
                wrapEl?.classList.add('hidden');
                clearBtn?.classList.add('hidden');
                if (sumRows) sumRows.textContent = '0';
                if (sumValid) sumValid.textContent = '0';
                if (sumInvalid) sumInvalid.textContent = '0';
                if (sumTotal) sumTotal.textContent = '$0.00';
                if (submitBtn) submitBtn.disabled = true;
                return;
            }
            const lines = raw.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
            const dataLines = lines[0]?.toLowerCase().startsWith('country') ? lines.slice(1) : lines;
            const capped = dataLines.slice(0, 1000);

            let valid = 0;
            let invalid = 0;
            let total = 0;
            const rowsHtml = capped.map((line, i) => {
                const [country = '', phone = '', amtStr = ''] = line.split(',').map((s) => s.trim());
                const digits = phone.replace(/\D/g, '');
                const amt = parseFloat(amtStr);
                const okCountry = /^[A-Za-z]{2}$/.test(country);
                const okPhone = digits.length >= 9 && digits.length <= 15;
                const okAmt = Number.isFinite(amt) && amt >= 1 && amt <= 500;
                const ok = okCountry && okPhone && okAmt;
                if (ok) { valid++; total += amt; } else { invalid++; }
                const reason = !okCountry ? 'Invalid country' : !okPhone ? 'Check phone' : !okAmt ? 'Invalid amount' : 'Valid';
                return `
                    <tr>
                        <td class="py-2.5 pr-3 text-slate-400">${i + 1}</td>
                        <td class="py-2.5 pr-3 font-semibold text-[#111827]">${country.toUpperCase() || '-'}</td>
                        <td class="py-2.5 pr-3 font-mono text-xs text-[#374151]">${phone || '-'}</td>
                        <td class="py-2.5 pr-3 font-semibold text-[#111827]">${Number.isFinite(amt) ? '$' + amt.toFixed(2) : '-'}</td>
                        <td class="py-2.5">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ${ok ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'}">${reason}</span>
                        </td>
                    </tr>
                `;
            }).join('');

            if (tbody) tbody.innerHTML = rowsHtml;
            emptyEl?.classList.add('hidden');
            wrapEl?.classList.remove('hidden');
            clearBtn?.classList.remove('hidden');
            if (sumRows) sumRows.textContent = String(capped.length);
            if (sumValid) sumValid.textContent = String(valid);
            if (sumInvalid) sumInvalid.textContent = String(invalid);
            if (sumTotal) sumTotal.textContent = `$${total.toFixed(2)}`;
            if (submitBtn) submitBtn.disabled = valid === 0;
            if (feedback) feedback.classList.add('hidden');
        };

        sampleBtn?.addEventListener('click', () => {
            if (textIn) textIn.value = SAMPLE_CSV;
            parseCsv();
        });
        tplBtn?.addEventListener('click', () => {
            const blob = new Blob([SAMPLE_CSV], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'nesvra-bulk-airtime-template.csv'; a.click();
            URL.revokeObjectURL(url);
        });
        clearBtn?.addEventListener('click', () => { if (textIn) textIn.value = ''; if (fileIn) fileIn.value = ''; parseCsv(); });
        textIn?.addEventListener('input', parseCsv);
        fileIn?.addEventListener('change', () => {
            const f = fileIn.files?.[0];
            if (!f) return;
            const reader = new FileReader();
            reader.onload = () => { if (textIn) textIn.value = String(reader.result || ''); parseCsv(); };
            reader.readAsText(f);
        });
        submitBtn?.addEventListener('click', () => {
            if (!feedback) return;
            feedback.textContent = `${sumValid?.textContent || '0'} valid rows (${sumTotal?.textContent || '$0.00'}) ready to queue once live recharge keys are enabled.`;
            feedback.classList.remove('hidden');
        });
    }

    // 31. Global Promo Code Copy Buttons (app/deals.php)
    document.querySelectorAll('[data-copy-code]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const code = btn.dataset.copyCode || '';
            navigator.clipboard?.writeText(code).catch(() => {});
            const label = btn.querySelector('span');
            if (label) {
                const orig = label.textContent;
                label.textContent = 'Copied';
                setTimeout(() => { label.textContent = orig; }, 1200);
            }
        });
    });

    // 32. Reusable Scroll-Timeline Steps Component (app/partials/steps-section.php)
    const hwReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!hwReducedMotion) {
        document.querySelectorAll('[data-hw-section]').forEach((sec) => {
            const track = sec.querySelector('[data-hw-track]');
            const glow = sec.querySelector('[data-hw-glow]');
            const steps = Array.from(sec.querySelectorAll('[data-hw-step]'));
            if (!track || !glow || !steps.length) return;

            sec.classList.add('hw-js');
            let ticking = false;

            const update = () => {
                ticking = false;
                const vh = window.innerHeight;
                const mark = vh * 0.5;
                const tr = track.getBoundingClientRect();

                const gh = glow.offsetHeight;
                const y = Math.max(0, Math.min(tr.height - gh, (mark - tr.top) - gh / 2));
                glow.style.transform = `translateY(${y}px)`;
                glow.style.opacity = (tr.top < vh && tr.bottom > 0) ? '1' : '0';

                let best = Infinity;
                let active = 0;
                steps.forEach((s, i) => {
                    const r = s.getBoundingClientRect();
                    const d = Math.abs(r.top + Math.min(r.height, 150) / 2 - mark);
                    const o = 1 - Math.min(1, d / (vh * 0.42)) * 0.82;
                    s.style.opacity = o.toFixed(2);
                    if (d < best) {
                        best = d;
                        active = i;
                    }
                });
                steps.forEach((s, i) => {
                    s.setAttribute('data-active', i === active ? 'true' : 'false');
                });
            };

            const onScroll = () => {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll);
            update();
        });
    }
});
