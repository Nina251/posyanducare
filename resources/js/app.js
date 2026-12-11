import 'bootstrap/js/dist/offcanvas';
import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/modal';

import { initPasswordToggles, initCharCounters, initAutoSubmit, initConfirmForms, initRegionCascade, initSidebar, initLocationPrefill, initDrawer, initStatusButtons, initThumbPreview } from './modules/forms';
import { initChecklist } from './modules/checklist';
import { initEditor } from './modules/editor';

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initPasswordToggles();
    initCharCounters();
    initAutoSubmit();
    initConfirmForms();
    initRegionCascade();
    initLocationPrefill();
    initDrawer();
    initStatusButtons();
    initThumbPreview();
    initChecklist();
    initEditor();

    // Modul berat dimuat hanya bila halaman memerlukannya.
    if (document.querySelector('[data-map]')) {
        import('./modules/map').then(({ initMap }) => initMap());
    }
    if (document.querySelector('[data-district-chart]')) {
        import('./modules/chart').then(({ initDistrictChart }) => initDistrictChart());
    }
});
