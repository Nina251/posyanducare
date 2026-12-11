// Interaksi form ringan. Seluruh validasi & otorisasi tetap di backend.

export function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        const input = document.getElementById(button.dataset.togglePassword);
        if (!input) return;
        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            button.querySelectorAll('[data-when]').forEach((el) => {
                el.hidden = (el.dataset.when === 'shown') !== show;
            });
        });
    });
}

export function initCharCounters() {
    document.querySelectorAll('[data-counter]').forEach((field) => {
        const output = document.querySelector(`[data-counter-for="${field.id}"]`);
        if (!output) return;
        const max = field.getAttribute('maxlength');
        const update = () => { output.textContent = max ? `${field.value.length}/${max}` : String(field.value.length); };
        field.addEventListener('input', update);
        update();
    });
}

export function initAutoSubmit() {
    document.querySelectorAll('[data-autosubmit]').forEach((field) => {
        field.addEventListener('change', () => field.form?.requestSubmit());
    });
}

export function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
}

/**
 * Dropdown wilayah bertingkat Provinsi → Kota → Kecamatan → Kelurahan.
 * Data pohon dari config/regions.php disisipkan sebagai JSON pada halaman.
 */
export function initRegionCascade() {
    document.querySelectorAll('[data-region-cascade]').forEach((root) => {
        const source = document.getElementById(root.dataset.regionCascade);
        if (!source) return;
        const tree = JSON.parse(source.textContent || '{}');
        const select = (level) => root.querySelector(`[data-region="${level}"]`);
        const levels = ['province', 'city', 'district', 'village'];

        const optionsFor = (level) => {
            const [p, c, d] = levels.slice(0, 3).map((l) => select(l)?.value || '');
            if (level === 'province') return Object.keys(tree);
            if (level === 'city') return p && tree[p] ? Object.keys(tree[p]) : [];
            if (level === 'district') return p && c && tree[p]?.[c] ? Object.keys(tree[p][c]) : [];
            return p && c && d && tree[p]?.[c]?.[d] ? tree[p][c][d] : [];
        };

        const fill = (level) => {
            const el = select(level);
            if (!el) return;
            const current = el.value || el.dataset.selected || '';
            const items = optionsFor(level);
            const placeholder = el.dataset.placeholder || 'Pilih';
            const empty = el.dataset.emptyPlaceholder || placeholder;
            el.innerHTML = '';
            el.append(new Option(items.length ? placeholder : empty, ''));
            items.forEach((name) => el.append(new Option(name, name, false, name === current)));
            el.disabled = items.length === 0;
            el.dataset.selected = '';
        };

        levels.forEach((level, index) => {
            select(level)?.addEventListener('change', () => {
                levels.slice(index + 1).forEach((next) => { const el = select(next); if (el) el.value = ''; fill(next); });
            });
        });
        levels.forEach(fill);
    });
}

export function initSidebar() {
    const sidebar = document.getElementById('pc-sidebar');
    const toggles = document.querySelectorAll('[data-sidebar-toggle]');
    if (!sidebar || !toggles.length) return;
    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        toggles.forEach((t) => t.setAttribute('aria-expanded', String(open)));
    };
    toggles.forEach((t) => t.addEventListener('click', (e) => { e.stopPropagation(); setOpen(!sidebar.classList.contains('is-open')); }));
    document.addEventListener('click', (e) => { if (sidebar.classList.contains('is-open') && !sidebar.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
}

/** Lokasi kegiatan terisi otomatis dari data Posyandu terpilih (form jadwal Admin). */
export function initLocationPrefill() {
    const select = document.querySelector('[data-location-source]');
    const input = document.getElementById(select?.dataset.locationSource || '');
    if (!select || !input) return;
    let touched = input.value !== '';
    input.addEventListener('input', () => { touched = true; });
    select.addEventListener('change', () => {
        const location = select.selectedOptions[0]?.dataset.location || '';
        if (!touched || input.value === '') { input.value = location; touched = false; }
    });
}

/** Laci form: Escape menutup (kembali ke halaman asal), fokus ke field bermasalah/pertama, body tidak ikut scroll. */
export function initDrawer() {
    const drawer = document.querySelector('[data-drawer]');
    if (!drawer) return;
    document.body.style.overflow = 'hidden';
    const target = drawer.querySelector('.is-invalid') || drawer.querySelector('.pc-drawer__body input:not([type=hidden]), .pc-drawer__body select, .pc-drawer__body textarea');
    target?.focus({ preventScroll: true });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.dataset.drawerClose) window.location.href = drawer.dataset.drawerClose;
    });
}

/** Tombol "Simpan draf" / "Terbitkan": memilih radio status sebelum form dikirim. Tanpa JS, radio yang dipilih tetap dipakai. */
export function initStatusButtons() {
    document.querySelectorAll('[data-set-status]').forEach((button) => {
        button.addEventListener('click', () => {
            const radio = button.form?.querySelector(`input[name="status"][value="${button.dataset.setStatus}"]`);
            if (radio) radio.checked = true;
        });
    });
}

/** Pratinjau thumbnail artikel: chip preset mengganti gambar pratinjau; unggahan menampilkan berkas lokal. */
export function initThumbPreview() {
    const preview = document.querySelector('[data-thumb-preview]');
    if (!preview) return;
    document.querySelectorAll('[data-thumb-src]').forEach((input) => {
        input.addEventListener('change', () => { if (input.checked) preview.src = input.dataset.thumbSrc; });
    });
    const file = document.querySelector('[data-thumb-file]');
    const label = document.querySelector('[data-thumb-file-name]');
    file?.addEventListener('change', () => {
        const chosen = file.files?.[0];
        if (!chosen) return;
        if (label) label.textContent = chosen.name;
        if (chosen.type.startsWith('image/')) preview.src = URL.createObjectURL(chosen);
    });
}
