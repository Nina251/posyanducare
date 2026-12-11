// Checklist kunjungan: status centang hanya di localStorage peramban (FR-PUB-016).
const STORAGE_KEY = 'posyanducare.checklist.v1';

function load() {
    try {
        const data = JSON.parse(window.localStorage.getItem(STORAGE_KEY) || '[]');
        return new Set(Array.isArray(data) ? data : []);
    } catch {
        return new Set();
    }
}

function save(set) {
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify([...set]));
    } catch {
        // Mode privat / penyimpanan penuh: checklist tetap bisa dipakai tanpa disimpan.
    }
}

export function initChecklist() {
    const root = document.querySelector('[data-checklist]');
    if (!root) return;
    const boxes = [...root.querySelectorAll('input[data-check-key]')];
    const counts = document.querySelectorAll('[data-check-count]');
    const bars = document.querySelectorAll('[data-check-bar]');
    const checked = load();

    const render = () => {
        const done = boxes.filter((b) => b.checked).length;
        counts.forEach((el) => { el.textContent = `${done}/${boxes.length}`; });
        document.querySelectorAll('[data-check-count-done]').forEach((el) => { el.textContent = String(done); });
        bars.forEach((el) => {
            el.style.width = `${boxes.length ? (done / boxes.length) * 100 : 0}%`;
            el.parentElement?.setAttribute('aria-valuenow', String(done));
        });
        boxes.forEach((b) => b.closest('.pc-check-item')?.classList.toggle('is-checked', b.checked));
    };

    boxes.forEach((box) => {
        box.checked = checked.has(box.dataset.checkKey);
        box.addEventListener('change', () => {
            box.checked ? checked.add(box.dataset.checkKey) : checked.delete(box.dataset.checkKey);
            save(checked);
            render();
        });
    });

    document.querySelectorAll('[data-check-reset]').forEach((btn) => btn.addEventListener('click', () => {
        checked.clear();
        boxes.forEach((b) => { b.checked = false; });
        save(checked);
        render();
    }));

    render();
}
