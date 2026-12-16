const FALLBACK_CORRIDOR_FEEDS = {
    diesel: {
        label: 'NCR Diesel Monitor (DOE Reference)',
        is_live: false,
        rows: [
            { name: 'Cleanfuel C5 Bagong Ilog', meta: 'TIER 1 PARTNER · Eulogio Rodriguez Jr. Ave (C5), Pasig', price: '₱53.95', net: 'Save ₱106.75 / 35L', highlight: true },
            { name: 'Petro Gazz Alabang-Zapote', meta: 'TIER 1 PARTNER · Alabang-Zapote Rd, Brgy. Pamplona, Las Pinas', price: '₱54.20', net: 'Save ₱98.00 / 35L', highlight: false },
            { name: 'Unioil Commonwealth Fairview', meta: 'TIER 2 OCR VERIFIED · Commonwealth Ave, Fairview, QC', price: '₱54.65', net: 'Save ₱82.25 / 35L', highlight: false },
            { name: 'DOE NCR Prevailing Baseline', meta: 'TIER 4 DOE WEEKLY MONITOR', price: '₱57.00', net: 'Benchmark', highlight: false, baseline: true },
        ],
    },
    unleaded_91: {
        label: 'NCR Unleaded 91 Monitor (DOE Reference)',
        is_live: false,
        rows: [
            { name: 'Cleanfuel C5 Bagong Ilog', meta: 'TIER 1 PARTNER · Eulogio Rodriguez Jr. Ave (C5), Pasig', price: '₱54.45', net: 'Save ₱106.75 / 35L', highlight: true },
            { name: 'Petro Gazz Alabang-Zapote', meta: 'TIER 1 PARTNER · Alabang-Zapote Rd, Brgy. Pamplona, Las Pinas', price: '₱54.80', net: 'Save ₱94.50 / 35L', highlight: false },
            { name: 'Unioil Commonwealth Fairview', meta: 'TIER 2 OCR VERIFIED · Commonwealth Ave, Fairview, QC', price: '₱55.30', net: 'Save ₱77.00 / 35L', highlight: false },
            { name: 'DOE NCR Prevailing Baseline', meta: 'TIER 4 DOE WEEKLY MONITOR', price: '₱57.50', net: 'Benchmark', highlight: false, baseline: true },
        ],
    },
    premium_95: {
        label: 'NCR Premium 95 Monitor (DOE Reference)',
        is_live: false,
        rows: [
            { name: 'Cleanfuel C5 Bagong Ilog', meta: 'TIER 1 PARTNER · Eulogio Rodriguez Jr. Ave (C5), Pasig', price: '₱57.90', net: 'Save ₱108.50 / 35L', highlight: true },
            { name: 'Petro Gazz Alabang-Zapote', meta: 'TIER 1 PARTNER · Alabang-Zapote Rd, Brgy. Pamplona, Las Pinas', price: '₱58.20', net: 'Save ₱98.00 / 35L', highlight: false },
            { name: 'Unioil Commonwealth Fairview', meta: 'TIER 2 OCR VERIFIED · Commonwealth Ave, Fairview, QC', price: '₱58.85', net: 'Save ₱75.25 / 35L', highlight: false },
            { name: 'DOE NCR Prevailing Baseline', meta: 'TIER 4 DOE WEEKLY MONITOR', price: '₱61.00', net: 'Benchmark', highlight: false, baseline: true },
        ],
    },
};

function formatPhp(value) {
    return '₱' + Number(value || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

function initCorridorTabs() {
    const card = document.getElementById('corridor-feed-card');
    const container = document.getElementById('corridor-feed-rows');
    const titleEl = document.getElementById('corridor-feed-title');
    const statusEl = document.getElementById('corridor-feed-status');
    const buttons = document.querySelectorAll('[data-corridor-grade]');
    if (!container || !buttons.length) return;

    let liveFeeds = {};
    if (card && card.getAttribute('data-corridor-feeds')) {
        try {
            liveFeeds = JSON.parse(card.getAttribute('data-corridor-feeds') || '{}');
        } catch (e) {
            liveFeeds = {};
        }
    }

    function render(grade) {
        const dbFeed = liveFeeds[grade];
        const feed = dbFeed && Array.isArray(dbFeed.rows) && dbFeed.rows.length > 0
            ? dbFeed
            : (FALLBACK_CORRIDOR_FEEDS[grade] || FALLBACK_CORRIDOR_FEEDS.diesel);

        if (titleEl) titleEl.textContent = feed.label;
        if (statusEl) statusEl.textContent = feed.is_live ? 'Live DB Synced' : 'DOE Reference';

        buttons.forEach((btn) => {
            const active = btn.getAttribute('data-corridor-grade') === grade;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('bg-[#0044E9]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-white/10', !active);
            btn.classList.toggle('text-slate-200', !active);
        });

        container.innerHTML = feed.rows
            .map((row) => {
                const rowBg = row.highlight
                    ? 'bg-emerald-500/15'
                    : row.baseline
                      ? 'bg-[#050C42]/60'
                      : '';
                const metaColor = row.highlight
                    ? 'font-semibold text-emerald-400'
                    : row.baseline
                      ? 'text-amber-400'
                      : 'text-sky-300';
                const netColor = row.baseline
                    ? 'text-slate-400'
                    : 'font-semibold text-emerald-400';
                return `
                    <div class="flex items-center justify-between gap-2.5 px-3.5 py-3 sm:gap-3 sm:px-5 sm:py-3.5 ${rowBg}">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-display text-[13px] sm:text-sm ${row.highlight ? 'font-bold' : 'font-semibold'} text-white">${row.name}</p>
                            <p class="mt-0.5 truncate font-numeric text-[10px] sm:text-[11px] ${metaColor}">${row.meta}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-numeric text-sm font-bold text-white sm:text-base">${row.price}<span class="text-[11px] font-normal text-slate-400 sm:text-xs">/L</span></p>
                            <p class="font-numeric text-[10px] sm:text-[11px] ${netColor}">${row.net}</p>
                        </div>
                    </div>
                `;
            })
            .join('');
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            render(btn.getAttribute('data-corridor-grade') || 'diesel');
        });
    });

    render('diesel');
}

function initSavingsEstimator() {
    const litersEl = document.getElementById('est-liters');
    const refillsEl = document.getElementById('est-refills');
    const spreadEl = document.getElementById('est-spread');
    const detourEl = document.getElementById('est-detour');
    if (!litersEl || !refillsEl || !spreadEl || !detourEl) return;

    const grossOut = document.getElementById('out-est-gross');
    const detourOut = document.getElementById('out-est-detour');
    const netOut = document.getElementById('out-est-net');
    const monthlyOut = document.getElementById('out-est-monthly');
    const annualOut = document.getElementById('out-est-annual');

    function update() {
        const liters = Math.max(0, parseFloat(litersEl.value) || 0);
        const refills = Math.max(0, parseFloat(refillsEl.value) || 0);
        const spread = Math.max(0, parseFloat(spreadEl.value) || 0);
        const detourKm = Math.max(0, parseFloat(detourEl.value) || 0);
        const gross = liters * spread;
        const detourCost = ((detourKm * 2) / 10) * 56.5;
        const net = Math.max(0, gross - detourCost);
        const monthly = net * refills * 4.33;
        const annual = monthly * 12;

        if (grossOut) grossOut.textContent = formatPhp(gross);
        if (detourOut) detourOut.textContent = '-' + formatPhp(detourCost);
        if (netOut) netOut.textContent = formatPhp(net);
        if (monthlyOut) monthlyOut.textContent = formatPhp(monthly);
        if (annualOut) annualOut.textContent = formatPhp(annual);
    }

    [litersEl, refillsEl, spreadEl, detourEl].forEach((el) => el.addEventListener('input', update));
    update();
}

function initFleetRoiCalculator() {
    const vehiclesEl = document.getElementById('roi-vehicles');
    const litersEl = document.getElementById('roi-liters');
    const spreadEl = document.getElementById('roi-spread');
    if (!vehiclesEl || !litersEl || !spreadEl) return;

    const vehiclesLabel = document.getElementById('out-roi-vehicles');
    const volumeOut = document.getElementById('out-roi-volume');
    const monthlyOut = document.getElementById('out-roi-monthly');
    const annualOut = document.getElementById('out-roi-annual');

    function update() {
        const vehicles = Math.max(1, parseInt(vehiclesEl.value, 10) || 1);
        const liters = Math.max(0, parseFloat(litersEl.value) || 0);
        const spread = Math.max(0, parseFloat(spreadEl.value) || 0);
        const monthlyLiters = vehicles * liters;
        const monthlySavings = monthlyLiters * spread;
        const annualSavings = monthlySavings * 12;

        if (vehiclesLabel) vehiclesLabel.textContent = `${vehicles} units`;
        if (volumeOut) volumeOut.textContent = `${monthlyLiters.toLocaleString('en-PH')} L`;
        if (monthlyOut) monthlyOut.textContent = formatPhp(monthlySavings);
        if (annualOut) annualOut.textContent = formatPhp(annualSavings);
    }

    [vehiclesEl, litersEl, spreadEl].forEach((el) => el.addEventListener('input', update));
    update();
}

function initSearchableSelects() {
    const selects = document.querySelectorAll('[data-searchable-select]');
    if (!selects.length) return;

    function closeAll(except) {
        selects.forEach((root) => {
            if (root === except) return;
            const panel = root.querySelector('[data-ss-panel]');
            const trigger = root.querySelector('[data-ss-trigger]');
            const chevron = root.querySelector('[data-ss-chevron]');
            if (panel) panel.classList.add('hidden');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            if (chevron) chevron.classList.remove('rotate-180');
        });
    }

    selects.forEach((root) => {
        const placeholder = root.getAttribute('data-placeholder') || 'Select an option';
        const trigger = root.querySelector('[data-ss-trigger]');
        const labelEl = root.querySelector('[data-ss-label]');
        const inputEl = root.querySelector('[data-ss-input]');
        const clearBtn = root.querySelector('[data-ss-clear]');
        const chevron = root.querySelector('[data-ss-chevron]');
        const panel = root.querySelector('[data-ss-panel]');
        const searchInput = root.querySelector('[data-ss-search]');
        const items = Array.from(root.querySelectorAll('[data-ss-item]'));
        const emptyEl = root.querySelector('[data-ss-empty]');

        if (!trigger || !panel) return;

        function setOpen(open) {
            if (open) closeAll(root);
            panel.classList.toggle('hidden', !open);
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', open);
            if (open && searchInput) {
                searchInput.value = '';
                filterOptions('');
                setTimeout(() => searchInput.focus(), 10);
            }
        }

        function filterOptions(query) {
            const q = query.trim().toLowerCase();
            let visibleCount = 0;
            items.forEach((li) => {
                const text = li.getAttribute('data-label') || '';
                const match = q === '' || text.includes(q);
                li.classList.toggle('hidden', !match);
                if (match) visibleCount++;
            });
            if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
        }

        function setSelection(value, label) {
            if (inputEl) {
                inputEl.value = value;
                inputEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (labelEl) {
                labelEl.textContent = label || placeholder;
                labelEl.classList.toggle('text-text-primary', Boolean(label));
                labelEl.classList.toggle('text-text-secondary', !label);
            }
            if (clearBtn) clearBtn.classList.toggle('hidden', !value);

            root.querySelectorAll('[data-ss-option]').forEach((optBtn) => {
                const isSelected = optBtn.getAttribute('data-value') === value && value !== '';
                optBtn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                optBtn.classList.toggle('bg-brand-tint', isSelected);
                optBtn.classList.toggle('font-medium', isSelected);
                optBtn.classList.toggle('text-brand-primary', isSelected);
                const check = optBtn.querySelector('[data-ss-check]');
                if (check) check.classList.toggle('hidden', !isSelected);
            });
        }

        trigger.addEventListener('click', () => {
            setOpen(panel.classList.contains('hidden'));
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setSelection('', '');
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                filterOptions(searchInput.value);
            });
        }

        root.querySelectorAll('[data-ss-option]').forEach((optBtn) => {
            optBtn.addEventListener('click', () => {
                setSelection(
                    optBtn.getAttribute('data-value') || '',
                    optBtn.getAttribute('data-label') || ''
                );
                setOpen(false);
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-searchable-select]')) {
            closeAll(null);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll(null);
    });
}

function initMobileMenu() {
    const toggleBtn = document.querySelector('[data-mobile-menu-toggle]');
    const panel = document.querySelector('[data-mobile-menu-panel]');
    if (!toggleBtn || !panel) return;

    toggleBtn.addEventListener('click', () => {
        const willOpen = panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !willOpen);
        toggleBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            panel.classList.add('hidden');
            toggleBtn.setAttribute('aria-expanded', 'false');
        });
    });
}

function initAccordions() {
    document.querySelectorAll('[data-accordion-group]').forEach((group) => {
        const items = Array.from(group.querySelectorAll('[data-accordion-item]'));
        const pills = Array.from(group.querySelectorAll('[data-approach-pill]'));

        function activate(index) {
            items.forEach((item, idx) => {
                const isOpen = idx === index;
                const btn = item.querySelector('[data-accordion-trigger]');
                const body = item.querySelector('[data-accordion-body]');
                const icon = item.querySelector('[data-accordion-icon]');
                if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                if (body) body.classList.toggle('hidden', !isOpen);
                if (icon) icon.textContent = isOpen ? '−' : '+';
            });

            pills.forEach((pill, idx) => {
                const isActive = idx === index;
                pill.classList.toggle('bg-[#0044E9]', isActive);
                pill.classList.toggle('text-white', isActive);
                pill.classList.toggle('border-[#0044E9]', isActive);
                pill.classList.toggle('bg-transparent', !isActive);
                pill.classList.toggle('text-[#040A47]', !isActive);
                pill.classList.toggle('dark:text-slate-200', !isActive);
                pill.classList.toggle('border-[#040A47]/40', !isActive);
                pill.classList.toggle('dark:border-white/25', !isActive);
            });
        }

        items.forEach((item, idx) => {
            const btn = item.querySelector('[data-accordion-trigger]');
            if (btn) {
                btn.addEventListener('click', () => activate(idx));
            }
        });

        pills.forEach((pill, idx) => {
            pill.addEventListener('click', () => activate(idx));
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCorridorTabs();
    initSavingsEstimator();
    initFleetRoiCalculator();
    initSearchableSelects();
    initMobileMenu();
    initAccordions();
});
