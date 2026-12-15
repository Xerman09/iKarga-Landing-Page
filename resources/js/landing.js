const CORRIDOR_FEEDS = {
    diesel: {
        label: 'Illustrative NCR Diesel Preview',
        rows: [
            { name: 'Cleanfuel C5 Pasig', meta: 'TIER 1 PARTNER · +0.6 km detour', price: '₱54.10', net: 'Net +₱119.50', highlight: true },
            { name: 'Unioil Commonwealth QC', meta: 'TIER 2 OCR VERIFIED · +1.1 km', price: '₱54.85', net: 'Net +₱86.20', highlight: false },
            { name: 'Seaoil Ortigas Ave', meta: 'TIER 1 PARTNER · +0.4 km', price: '₱55.40', net: 'Net +₱75.80', highlight: false },
            { name: 'City DOE Baseline Average', meta: 'TIER 4 DOE PREVAILING', price: '₱57.90', net: 'Benchmark', highlight: false, baseline: true },
        ],
    },
    unleaded_91: {
        label: 'Illustrative NCR Unleaded 91 Preview',
        rows: [
            { name: 'Unioil Shaw Blvd Mandaluyong', meta: 'TIER 1 PARTNER · +0.5 km detour', price: '₱57.65', net: 'Net +₱115.20', highlight: true },
            { name: 'Cleanfuel Quezon Ave QC', meta: 'TIER 1 PARTNER · +0.9 km', price: '₱58.20', net: 'Net +₱91.40', highlight: false },
            { name: 'Petro Gazz Sucat Las Piñas', meta: 'TIER 2 OCR VERIFIED · +0.7 km', price: '₱58.55', net: 'Net +₱80.10', highlight: false },
            { name: 'City DOE Baseline Average', meta: 'TIER 4 DOE PREVAILING', price: '₱61.10', net: 'Benchmark', highlight: false, baseline: true },
        ],
    },
    premium_95: {
        label: 'Illustrative NCR Premium 95 Preview',
        rows: [
            { name: 'Seaoil Alabang-Zapote Rd', meta: 'TIER 1 PARTNER · +0.6 km detour', price: '₱59.40', net: 'Net +₱126.80', highlight: true },
            { name: 'Cleanfuel EDSA Guadalupe', meta: 'TIER 2 OCR VERIFIED · +0.8 km', price: '₱60.15', net: 'Net +₱97.50', highlight: false },
            { name: 'Petron Macapagal Blvd', meta: 'TIER 1 PARTNER · +1.0 km', price: '₱60.60', net: 'Net +₱78.40', highlight: false },
            { name: 'City DOE Baseline Average', meta: 'TIER 4 DOE PREVAILING', price: '₱63.20', net: 'Benchmark', highlight: false, baseline: true },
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
    const container = document.getElementById('corridor-feed-rows');
    const titleEl = document.getElementById('corridor-feed-title');
    const buttons = document.querySelectorAll('[data-corridor-grade]');
    if (!container || !buttons.length) return;

    function render(grade) {
        const feed = CORRIDOR_FEEDS[grade] || CORRIDOR_FEEDS.diesel;
        if (titleEl) titleEl.textContent = feed.label;

        buttons.forEach((btn) => {
            const active = btn.getAttribute('data-corridor-grade') === grade;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('bg-brand-primary', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-white/10', !active);
            btn.classList.toggle('text-slate-300', !active);
        });

        container.innerHTML = feed.rows
            .map((row) => {
                const rowBg = row.highlight
                    ? 'bg-emerald-500/10'
                    : row.baseline
                      ? 'opacity-85'
                      : '';
                const metaColor = row.highlight
                    ? 'font-semibold text-status-savings'
                    : row.baseline
                      ? 'text-status-alert'
                      : 'text-brand-primary dark:text-brand-accent';
                const netColor = row.baseline
                    ? 'text-text-secondary dark:text-slate-400'
                    : 'font-semibold text-status-savings';
                return `
                    <div class="flex items-center justify-between px-4 py-3.5 ${rowBg}">
                        <div>
                            <p class="font-display text-sm ${row.highlight ? 'font-bold' : 'font-semibold'} text-text-primary dark:text-white">${row.name}</p>
                            <p class="mt-0.5 font-numeric text-[11px] ${metaColor}">${row.meta}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-numeric text-base font-bold text-text-primary dark:text-white">${row.price}<span class="text-xs font-normal text-text-secondary dark:text-slate-400">/L</span></p>
                            <p class="font-numeric text-[11px] ${netColor}">${row.net}</p>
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

document.addEventListener('DOMContentLoaded', () => {
    initCorridorTabs();
    initSavingsEstimator();
    initFleetRoiCalculator();
    initSearchableSelects();
    initMobileMenu();
});
