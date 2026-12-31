// IgniteGen 4 — IgniteGen UI JS entry point

import '../scss/ignitegen.scss';

import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Select-all checkbox for table list on the generate page
    const selectAll = document.getElementById('select-all-tables');
    if (selectAll) {
        selectAll.addEventListener('change', (e) => {
            document.querySelectorAll('input[name="tables[]"]').forEach((cb) => {
                cb.checked = e.target.checked;
            });
        });
    }

    // Confirm destructive actions
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (! confirm(el.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
