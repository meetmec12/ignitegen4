// IgniteGen 4 — Application JS entry point

import '../scss/app.scss';

import * as bootstrap from 'bootstrap';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-responsive-bs5';

// Auto-initialize DataTables on any table with the .datatable class
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('table.datatable').forEach((el) => {
        new DataTable(el, {
            responsive: true,
            pageLength: 25,
        });
    });

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert').forEach((alert) => {
        setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 5000);
    });
});
