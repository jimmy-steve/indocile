<style>
    .fz-contributors {
        color: #f5e9d7;
    }

    .fz-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .fz-kicker {
        color: #f05a43;
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .fz-title {
        color: #fff;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 950;
        text-transform: uppercase;
        letter-spacing: -.05em;
        margin: 5px 0;
    }

    .fz-description,
    .fz-muted {
        color: #a8a29b;
        font-size: .88rem;
    }

    .fz-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        color: #f5e9d7;
        background: #292929;
        border: 1px solid #484848;
        border-radius: 5px;
        font-weight: 800;
        font-size: .82rem;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .fz-btn:hover {
        color: #fff;
        border-color: #f05a43;
        background: #352622;
    }

    .fz-btn-primary {
        color: #fff;
        background: #d94332;
        border-color: #d94332;
    }

    .fz-btn-primary:hover {
        background: #f05a43;
        border-color: #f05a43;
    }

    .fz-btn-danger {
        color: #ff8d80;
        border-color: #733b35;
    }

    .fz-panel {
        background: #202020;
        border: 1px solid #393939;
        border-radius: 8px;
        padding: 22px;
    }

    .fz-stat {
        background: #202020;
        border: 1px solid #393939;
        border-left: 3px solid #f05a43;
        border-radius: 6px;
        padding: 18px;
        height: 100%;
    }

    .fz-stat-label {
        color: #aaa;
        font-size: .75rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .fz-stat-value {
        display: block;
        color: #fff;
        font-size: 2rem;
        font-weight: 950;
        margin-top: 5px;
    }

    .fz-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .fz-contributors .form-control,
    .fz-contributors .form-select,
    .fz-contributors textarea {
        color: #f5e9d7;
        background-color: #181818;
        border: 1px solid #484848;
        border-radius: 5px;
    }

    .fz-contributors .form-control:focus,
    .fz-contributors .form-select:focus,
    .fz-contributors textarea:focus {
        color: #fff;
        background-color: #181818;
        border-color: #f05a43;
        box-shadow: 0 0 0 .2rem rgba(240, 90, 67, .12);
    }

    .fz-contributors .form-control::placeholder {
        color: #777;
    }

    .fz-contributors .form-label {
        color: #eee;
        font-size: .82rem;
        font-weight: 800;
    }

    .fz-contributors .form-text {
        color: #999;
    }

    .fz-table {
        width: 100%;
        border-collapse: collapse;
    }

    .fz-table th {
        padding: 13px 12px;
        color: #999;
        font-size: .7rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .08em;
        border-bottom: 1px solid #444;
        white-space: nowrap;
    }

    .fz-table td {
        padding: 14px 12px;
        color: #e8dfd4;
        border-bottom: 1px solid #343434;
        vertical-align: middle;
    }

    .fz-table tbody tr:hover {
        background: #292929;
    }

    .fz-avatar {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #484848;
        background: #303030;
    }

    .fz-avatar-large {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #484848;
        background: #303030;
    }

    .fz-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f05a43;
        background: #303030;
        border: 1px solid #484848;
    }

    .fz-avatar-placeholder.fz-avatar {
        font-size: 1.5rem;
    }

    .fz-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 3px;
        font-size: .7rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .fz-status-active {
        color: #9be3ad;
        background: #183b27;
    }

    .fz-status-inactive {
        color: #e4a7a0;
        background: #462522;
    }

    .fz-type {
        display: inline-block;
        padding: 5px 8px;
        color: #f5c1a9;
        background: #382721;
        border: 1px solid #694033;
        border-radius: 3px;
        font-size: .72rem;
        font-weight: 800;
    }

    .fz-profile-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px;
        padding: 28px;
        background: #252525;
        border: 1px solid #414141;
        border-radius: 8px;
    }

    .fz-section-title {
        color: #fff;
        font-size: 1.1rem;
        font-weight: 900;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .fz-info-label {
        color: #999;
        font-size: .7rem;
        font-weight: 900;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .fz-info-value {
        color: #f5e9d7;
        overflow-wrap: anywhere;
    }

    .fz-empty {
        padding: 55px 20px;
        text-align: center;
        color: #999;
    }

    .fz-empty i {
        color: #f05a43;
        font-size: 2.5rem;
    }

    .fz-contributors .pagination {
        --bs-pagination-bg: #252525;
        --bs-pagination-color: #f5e9d7;
        --bs-pagination-border-color: #444;
        --bs-pagination-hover-bg: #38302d;
        --bs-pagination-hover-color: #fff;
        --bs-pagination-active-bg: #d94332;
        --bs-pagination-active-border-color: #d94332;
    }

    @media(max-width:767px) {
        .fz-panel {
            padding: 15px;
        }

        .fz-profile-header {
            padding: 20px;
        }
    }
</style>
