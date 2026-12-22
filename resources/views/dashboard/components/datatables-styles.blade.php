<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .ssp-dt-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        padding: 1.1rem 1.25rem;
    }

    .ssp-dt-card .dt-container .row:first-child {
        margin-bottom: 0.9rem;
        align-items: center;
        gap: 0.5rem 0;
    }

    .ssp-dt-card .dt-container .row:last-child {
        margin-top: 0.95rem;
        align-items: center;
        gap: 0.5rem 0;
    }

    .ssp-dt-card .dt-length label,
    .ssp-dt-card .dt-search label {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--ssp-text-muted);
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0;
    }

    .ssp-dt-card .dt-length select.form-select {
        border-radius: 999px;
        border: 1px solid #CBD5E1;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--ssp-text-dark);
        padding: 0.35rem 2rem 0.35rem 0.85rem;
        width: auto;
    }

    .ssp-dt-card .dt-search input.form-control {
        border-radius: 999px;
        border: 1px solid #CBD5E1;
        font-size: 0.82rem;
        padding: 0.38rem 0.95rem;
        min-width: 220px;
    }

    .ssp-dt-card .dt-search input.form-control:focus,
    .ssp-dt-card .dt-length select.form-select:focus {
        border-color: var(--ssp-primary);
        box-shadow: 0 0 0 3px rgba(22, 58, 112, 0.1);
    }

    .ssp-dt-card .dt-info {
        font-size: 0.8rem;
        color: var(--ssp-text-muted);
    }

    .ssp-dt-card .dt-paging .pagination {
        margin-bottom: 0;
        gap: 0.25rem;
    }

    .ssp-dt-card .dt-paging .page-link {
        border-radius: 8px !important;
        border: 1px solid #E2E8F0;
        color: var(--ssp-text-dark);
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0.38rem 0.72rem;
        background-color: #FFFFFF;
    }

    .ssp-dt-card .dt-paging .page-link:hover {
        background-color: #F1F5F9;
        color: var(--ssp-primary);
    }

    .ssp-dt-card .dt-paging .page-item.active .page-link {
        background-color: var(--ssp-shell);
        border-color: var(--ssp-shell);
        color: #FFFFFF;
        font-weight: 600;
    }

    .ssp-dt-card .dt-paging .page-item.disabled .page-link {
        opacity: 0.45;
        background-color: #FFFFFF;
    }

    .ssp-table-wrap {
        /* border: 1px solid #E2E8F0; */
        border-radius: 12px;
        overflow: hidden;
    }

    .ssp-table {
        margin-bottom: 0 !important;
        vertical-align: middle;
        width: 100% !important;
    }

    .ssp-table thead th {
        background-color: var(--ssp-shell) !important;
        color: #FFFFFF !important;
        font-size: 0.79rem;
        font-weight: 600;
        padding: 0.85rem 0.85rem !important;
        border-bottom: 0 !important;
        white-space: nowrap;
    }

    .ssp-table thead th span.dt-column-order {
        opacity: 0.65;
    }

    .ssp-table tbody td {
        padding: 0.82rem 0.85rem;
        font-size: 0.83rem;
        color: var(--ssp-text-dark);
        border-color: #EEF2F6;
    }

    .ssp-table tbody tr:hover > td {
        background-color: #F8FAFC;
    }

    .ssp-table tbody tr.ssp-row-urgent > td {
        background-color: #FFF5F5 !important;
    }

    .ssp-table tbody tr.ssp-row-urgent:hover > td {
        background-color: #FEECEC !important;
    }

    .ssp-row-urgent .ssp-urgent-text {
        color: #DC2626 !important;
        font-weight: 500;
    }

    .ssp-action-btn {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .ssp-action-view {
        background-color: #EFF6FF;
        color: #2563EB;
        border-color: #BFDBFE;
    }

    .ssp-action-view:hover {
        background-color: #2563EB;
        color: #FFFFFF;
        border-color: #2563EB;
    }

    .ssp-action-edit {
        background-color: #E6F7F4;
        color: #163A70;
        border-color: #BCEBE2;
    }

    .ssp-action-edit:hover {
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        border-color: var(--ssp-secondary);
    }

    .ssp-action-delete {
        background-color: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .ssp-action-delete:hover {
        background-color: #DC2626;
        color: #FFFFFF;
        border-color: #DC2626;
    }
</style>
