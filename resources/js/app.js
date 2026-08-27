import '@tabler/core/dist/js/tabler.min.js';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-responsive-bs5';
import * as bootstrap from 'bootstrap';

const setTheme = (theme) => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
};

const setDesktopSidebarState = (isCollapsed) => {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const icon = document.querySelector('[data-sidebar-toggle-icon]');

    document.body.classList.toggle('sidebar-collapsed', isCollapsed);
    toggle?.setAttribute('aria-expanded', String(!isCollapsed));
    toggle?.setAttribute('aria-label', isCollapsed ? 'Tampilkan sidebar' : 'Ciutkan sidebar');
    toggle?.setAttribute('title', isCollapsed ? 'Tampilkan sidebar' : 'Ciutkan sidebar');
    icon?.classList.toggle('ti-layout-sidebar-left-collapse', !isCollapsed);
    icon?.classList.toggle('ti-layout-sidebar-left-expand', isCollapsed);
};

setTheme(localStorage.getItem('theme') || 'light');

const dataTableLanguage = {
    search: 'Cari:',
    lengthMenu: 'Tampilkan _MENU_',
    info: 'Menampilkan _START_-_END_ dari _TOTAL_ data',
    infoEmpty: 'Belum ada data',
    zeroRecords: 'Data tidak ditemukan',
    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
};

const renumberDataTable = function () {
    const table = this.api();
    const start = table.page.info().start;

    table.column(0, { page: 'current' }).nodes().each((cell, index) => {
        cell.textContent = start + index + 1;
    });
};

document.addEventListener('DOMContentLoaded', () => {
    setDesktopSidebarState(localStorage.getItem('sidebar-collapsed') === 'true');

    document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
        const nextTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        setTheme(nextTheme);
    });

    document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
        const isCollapsed = !document.body.classList.contains('sidebar-collapsed');
        setDesktopSidebarState(isCollapsed);
        localStorage.setItem('sidebar-collapsed', String(isCollapsed));
    });

    const modalToReopen = document.querySelector('[data-auto-open-modal]');

    if (modalToReopen) {
        bootstrap.Modal.getOrCreateInstance(modalToReopen).show();
    }

    document.querySelectorAll('[data-lampiran-modal]').forEach((modal) => {
        const preview = modal.querySelector('[data-lampiran-preview]');

        modal.addEventListener('shown.bs.modal', () => {
            if (preview && !preview.getAttribute('src')) {
                preview.setAttribute('src', preview.dataset.src);
            }
        });

        modal.addEventListener('hidden.bs.modal', () => preview?.removeAttribute('src'));
    });

    document.querySelectorAll('[data-logout-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const logoutModal = document.querySelector('#logout-modal');
            const mobileSidebar = document.querySelector('#mobile-sidebar');
            const activeOffcanvas = mobileSidebar ? bootstrap.Offcanvas.getInstance(mobileSidebar) : null;
            const showLogoutModal = () => bootstrap.Modal.getOrCreateInstance(logoutModal).show();

            if (activeOffcanvas && mobileSidebar.classList.contains('show')) {
                mobileSidebar.addEventListener('hidden.bs.offcanvas', showLogoutModal, { once: true });
                activeOffcanvas.hide();
            } else {
                showLogoutModal();
            }
        });
    });

    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector(`button[type='submit']`);

            if (button) {
                button.disabled = true;
                button.querySelector('.spinner-border')?.classList.remove('d-none');
            }
        });
    });

    if (document.querySelector('#users-table')) {
        new DataTable('#users-table', {
            language: dataTableLanguage,
            drawCallback: renumberDataTable,
            responsive: {
                details: { type: 'inline', target: 0 },
            },
            columnDefs: [
                {
                    targets: 0,
                    className: 'datatable-number-column',
                    width: '52px',
                    orderable: false,
                    searchable: false,
                    responsivePriority: 0,
                },
                { targets: 1, responsivePriority: 1 },
                { targets: 3, responsivePriority: 2, orderable: false },
            ],
            order: [[1, 'asc']],
        });
    }

    if (document.querySelector('#sertipikats-table')) {
        new DataTable('#sertipikats-table', {
            language: dataTableLanguage,
            drawCallback: renumberDataTable,
            responsive: {
                details: { type: 'inline', target: 0 },
            },
            columnDefs: [
                {
                    targets: 0,
                    className: 'datatable-number-column',
                    width: '52px',
                    orderable: false,
                    searchable: false,
                    responsivePriority: 0,
                },
                { targets: 1, responsivePriority: 1 },
                { targets: 3, responsivePriority: 2 },
                { targets: 8, responsivePriority: 3, orderable: false, searchable: false },
                { targets: 4, responsivePriority: 4 },
                { targets: 7, responsivePriority: 5, orderable: false, searchable: false },
            ],
            order: [[1, 'asc']],
        });
    }

    if (document.querySelector('#lokasi-pihak-table')) {
        new DataTable('#lokasi-pihak-table', {
            language: dataTableLanguage,
            drawCallback: renumberDataTable,
            responsive: {
                details: { type: 'inline', target: 0 },
            },
            columnDefs: [
                {
                    targets: 0,
                    className: 'datatable-number-column',
                    width: '52px',
                    orderable: false,
                    searchable: false,
                    responsivePriority: 0,
                },
                { targets: 1, responsivePriority: 1 },
                { targets: 5, responsivePriority: 2, orderable: false, searchable: false },
                { targets: 3, responsivePriority: 3 },
            ],
            order: [[1, 'asc']],
        });
    }

    if (document.querySelector('#riwayats-table')) {
        new DataTable('#riwayats-table', {
            language: dataTableLanguage,
            drawCallback: renumberDataTable,
            responsive: {
                details: { type: 'inline', target: 0 },
            },
            columnDefs: [
                {
                    targets: 0,
                    className: 'datatable-number-column',
                    width: '52px',
                    orderable: false,
                    searchable: false,
                    responsivePriority: 0,
                },
                { targets: 1, responsivePriority: 1 },
                { targets: 3, responsivePriority: 2 },
                { targets: 6, responsivePriority: 3, orderable: false, searchable: false },
                { targets: 5, responsivePriority: 4, orderable: false, searchable: false },
            ],
            order: [[4, 'desc']],
        });
    }

    document.querySelectorAll('.alert-floating').forEach((alert) => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 3500);
    });
});
