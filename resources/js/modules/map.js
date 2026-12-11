import L from 'leaflet';

/**
 * Peta Cari Posyandu (Leaflet + OpenStreetMap). Pin bernomor merah; pin terpilih hijau
 * dan kartu Posyandu-nya tampil di pojok kanan bawah (sesuai frame "Cari Posyandu — Peta").
 */
export function initMap() {
    const el = document.querySelector('[data-map]');
    const source = document.getElementById(el?.dataset.map || '');
    if (!el || !source) return;
    const points = JSON.parse(source.textContent || '[]');
    const cards = [...document.querySelectorAll('[data-map-card]')];

    const map = L.map(el, { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    const markers = points.map((p, index) => {
        const icon = L.divIcon({
            className: '',
            html: `<div class="pc-map-pin"><span>${index + 1}</span></div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
        });
        const marker = L.marker([p.lat, p.lng], { icon, title: `${index + 1}. ${p.name}`, alt: p.name, keyboard: true }).addTo(map);
        marker.on('click', () => select(index));
        marker.on('keypress', (e) => { if (e.originalEvent.key === 'Enter') select(index); });
        return marker;
    });

    function select(index) {
        markers.forEach((m, i) => m.getElement()?.querySelector('.pc-map-pin')?.classList.toggle('is-selected', i === index));
        cards.forEach((c) => { c.hidden = Number(c.dataset.mapCard) !== index; });
    }

    document.querySelectorAll('[data-map-close]').forEach((btn) => btn.addEventListener('click', () => {
        cards.forEach((c) => { c.hidden = true; });
        markers.forEach((m) => m.getElement()?.querySelector('.pc-map-pin')?.classList.remove('is-selected'));
    }));

    if (markers.length) {
        map.fitBounds(L.featureGroup(markers).getBounds().pad(0.25), { maxZoom: 14 });
        select(0);
    } else {
        map.setView([-7.95, 112.62], 11);
    }
}
