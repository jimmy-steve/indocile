<style>
    .ind-fanzines-admin {
        --ind-red: #d92727;
        --ind-paper: #e8e3d5;
        --ind-panel: #202020;
        --ind-border: #393939;
        color: var(--ind-paper);
    }

    .ind-fanzines-admin .ind-admin-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .ind-fanzines-admin .ind-kicker {
        color: var(--ind-red);
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-page-title {
        margin: 5px 0;
        color: var(--ind-panel);
        font-size: clamp(2rem, 5vw, 3.4rem);
        font-weight: 900;
        line-height: .98;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-admin-description {
        color: #aaa49a;
        margin: 8px 0 0;
    }

    .ind-fanzines-admin .ind-panel {
        background: var(--ind-panel);
        border: 1px solid var(--ind-border);
        border-radius: 5px;
        padding: 22px;
    }

    .ind-fanzines-admin .ind-stat {
        height: 100%;
        background: #202020;
        border: 1px solid var(--ind-border);
        border-left: 4px solid var(--ind-red);
        padding: 18px;
    }

    .ind-fanzines-admin .ind-stat-label {
        color: #aaa49a;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-stat-value {
        display: block;
        margin-top: 7px;
        color: #fff;
        font-size: 2rem;
        font-weight: 900;
        line-height: 1;
    }

    .ind-fanzines-admin .ind-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .ind-fanzines-admin .form-control,
    .ind-fanzines-admin .form-select {
        min-height: 44px;
        color: #f5f2e9;
        background-color: #151515;
        border: 1px solid #454545;
        border-radius: 3px;
    }

    .ind-fanzines-admin textarea.form-control {
        min-height: 130px;
    }

    .ind-fanzines-admin .form-control:focus,
    .ind-fanzines-admin .form-select:focus {
        color: #fff;
        background-color: #151515;
        border-color: var(--ind-red);
        box-shadow: 0 0 0 .2rem rgb(217 39 39 / 15%);
    }

    .ind-fanzines-admin .form-control::placeholder {
        color: #777;
    }

    .ind-fanzines-admin .form-label {
        color: #e8e3d5;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .form-text {
        color: #928c83;
    }

    .ind-fanzines-admin .ind-table {
        width: 100%;
        color: #e8e3d5;
        vertical-align: middle;
    }

    .ind-fanzines-admin .ind-table th {
        padding: 14px 12px;
        color: #928c83;
        background: #181818;
        border-bottom: 1px solid #454545;
        font-size: .7rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ind-fanzines-admin .ind-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #353535;
    }

    .ind-fanzines-admin .ind-table tbody tr:hover {
        background: rgb(255 255 255 / 3%);
    }

    .ind-fanzines-admin .ind-cover-thumb {
        width: 66px;
        height: 84px;
        object-fit: cover;
        background: #111;
        border: 1px solid #555;
    }

    .ind-fanzines-admin .ind-cover-placeholder {
        display: grid;
        place-items: center;
        width: 66px;
        height: 84px;
        color: #777;
        background: #151515;
        border: 1px dashed #555;
        font-size: 1.4rem;
    }

    .ind-fanzines-admin .ind-item-title {
        color: #fff;
        font-weight: 900;
        text-decoration: none;
    }

    .ind-fanzines-admin .ind-item-title:hover {
        color: var(--ind-red);
    }

    .ind-fanzines-admin .ind-muted {
        color: #999187;
        font-size: .84rem;
    }

    .ind-fanzines-admin .ind-status {
        display: inline-block;
        padding: 5px 9px;
        border: 1px solid #555;
        border-radius: 2px;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-status-published {
        color: #a9e2b4;
        border-color: #426e4a;
        background: #1b3020;
    }

    .ind-fanzines-admin .ind-status-draft {
        color: #e8d49a;
        border-color: #74602d;
        background: #332b19;
    }

    .ind-fanzines-admin .ind-status-archived {
        color: #c0b9ae;
        border-color: #555;
        background: #292929;
    }

    .ind-fanzines-admin .ind-featured {
        color: #ff7777;
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid #555;
        border-radius: 3px;
        color: #eee;
        background: #292929;
        font-size: .76rem;
        font-weight: 900;
        letter-spacing: .05em;
        text-decoration: none;
        text-transform: uppercase;
        transition: .2s ease;
    }

    .ind-fanzines-admin .ind-btn:hover {
        color: #fff;
        background: #393939;
        border-color: #888;
    }

    .ind-fanzines-admin .ind-btn-primary {
        color: #fff;
        background: var(--ind-red);
        border-color: var(--ind-red);
    }

    .ind-fanzines-admin .ind-btn-primary:hover {
        background: #b91f1f;
        border-color: #b91f1f;
    }

    .ind-fanzines-admin .ind-btn-danger {
        color: #ff8585;
        border-color: #783737;
    }

    .ind-fanzines-admin .ind-btn-danger:hover {
        background: #4a2020;
    }

    .ind-fanzines-admin .ind-form-section {
        padding: 22px 0;
        border-bottom: 1px solid #383838;
    }

    .ind-fanzines-admin .ind-form-section:first-child {
        padding-top: 0;
    }

    .ind-fanzines-admin .ind-form-section:last-child {
        border-bottom: 0;
    }

    .ind-fanzines-admin .ind-section-title {
        margin-bottom: 5px;
        color: #fff;
        font-size: 1.05rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-image-preview {
        display: block;
        width: 190px;
        max-height: 260px;
        object-fit: cover;
        background: #111;
        border: 1px solid #555;
    }

    .ind-fanzines-admin .ind-detail-label {
        color: #928c83;
        font-size: .7rem;
        font-weight: 900;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .ind-fanzines-admin .ind-detail-value {
        color: #fff;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .ind-fanzines-admin .ind-empty {
        padding: 45px 20px;
        color: #aaa49a;
        text-align: center;
    }

    .ind-fanzines-admin .ind-empty i {
        display: block;
        margin-bottom: 12px;
        color: var(--ind-red);
        font-size: 2rem;
    }

    .ind-fanzines-admin .pagination {
        margin-bottom: 0;
    }

    .ind-fanzines-admin .page-link {
        color: #eee;
        background: #202020;
        border-color: #444;
    }

    .ind-fanzines-admin .page-item.active .page-link {
        color: #fff;
        background: var(--ind-red);
        border-color: var(--ind-red);
    }

    @media (max-width: 767px) {
        .ind-fanzines-admin .ind-panel {
            padding: 15px;
        }

        .ind-fanzines-admin .ind-toolbar>* {
            width: 100%;
        }

        .ind-fanzines-admin .ind-table {
            min-width: 760px;
        }
    }


    .ind-module-nav {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .ind-module-nav-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 18px 20px;
        color: #f5e9d7;
        text-decoration: none;
        background: #202020;
        border: 1px solid #393939;
        border-radius: 8px;
        transition: .2s ease;
    }

    .ind-module-nav-item i {
        font-size: 1.4rem;
        color: #f05a43;
        margin-bottom: 5px;
    }

    .ind-module-nav-item span {
        font-size: 1rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ind-module-nav-item small {
        color: #aaa;
        font-size: .78rem;
    }

    .ind-module-nav-item:hover,
    .ind-module-nav-item.active {
        color: #fff;
        border-color: #f05a43;
        background: #292321;
    }

    @media (max-width: 767px) {
        .ind-module-nav {
            grid-template-columns: 1fr;
        }
    }
</style>
