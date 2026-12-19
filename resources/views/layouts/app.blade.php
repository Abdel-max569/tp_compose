<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord') — Maison Nova</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1c1c1a;
            --ink-muted: #5f5f5a;
            --ink-faint: #8a8a84;
            --paper: #f7f6f3;
            --paper-warm: #f2f0eb;
            --white: #ffffff;
            --line: #e4e2dc;
            --line-light: #eceae5;
            --moss: #2e5a4b;
            --moss-dark: #23473b;
            --moss-soft: #e8efec;
            --danger: #b54a3c;
            --danger-soft: #fbefed;
            --amber: #b8872a;
            --amber-soft: #fbf5e8;
            --blue: #4a6a8a;
            --blue-soft: #eef3f7;
            --radius: 10px;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: var(--paper);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; }

        .app {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px 1fr;
        }

        /* Sidebar */
        .sidebar {
            background: #fbfaf7;
            border-right: 1px solid var(--line);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 8px;
            margin-bottom: 36px;
        }
        .sidebar-mark {
            width: 36px;
            height: 36px;
            border: 1px solid #cfd7d3;
            background: var(--moss-soft);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 19px;
            color: var(--moss);
            flex-shrink: 0;
        }
        .sidebar-name {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink);
        }
        .sidebar-label {
            padding: 0 12px;
            margin: 0 0 10px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--ink-faint);
        }
        .nav { display: flex; flex-direction: column; gap: 4px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 8px;
            font-size: 14px;
            color: var(--ink-muted);
            transition: background-color 0.16s ease, color 0.16s ease;
        }
        .nav-link:hover {
            background: #f0efea;
            color: var(--ink);
        }
        .nav-link.active {
            background: var(--moss-soft);
            color: var(--moss-dark);
            font-weight: 500;
        }
        .nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.85;
        }
        .sidebar-spacer { flex: 1; }
        .sidebar-user {
            padding: 18px 12px 0;
            border-top: 1px solid var(--line);
            margin-top: 20px;
        }
        .sidebar-user-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--ink);
            margin: 0 0 2px 0;
        }
        .sidebar-user-email {
            font-size: 12px;
            color: var(--ink-faint);
            margin: 0 0 14px 0;
            word-break: break-word;
        }
        .logout-btn {
            background: none;
            border: none;
            padding: 0;
            font-size: 13px;
            color: var(--ink-muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .logout-btn:hover { color: var(--danger); }

        /* Main */
        .main {
            min-width: 0;
            padding: 36px 40px 48px;
        }
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .page-kicker {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--moss);
            margin: 0 0 10px 0;
        }
        .page-title {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 38px;
            line-height: 1.15;
            font-weight: 400;
            margin: 0;
            color: var(--ink);
            letter-spacing: -0.01em;
        }
        .page-subtitle {
            margin: 10px 0 0;
            font-size: 15px;
            color: var(--ink-muted);
            line-height: 1.7;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--moss);
            color: #f7f8f6;
        }
        .btn-primary:hover { background: var(--moss-dark); }
        .btn-ghost {
            background: transparent;
            color: var(--ink-muted);
            border-color: var(--line);
        }
        .btn-ghost:hover { background: #f0efea; color: var(--ink); }
        .btn-danger {
            background: transparent;
            color: #a33f33;
            border-color: #eadad7;
        }
        .btn-danger:hover { background: var(--danger-soft); }
        .btn-sm {
            padding: 7px 12px;
            font-size: 13px;
        }

        /* Cards / panels */
        .panel {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
        }
        .panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--line-light);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .panel-title {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
            color: var(--ink);
        }
        .panel-subtitle {
            margin: 5px 0 0;
            font-size: 13px;
            color: var(--ink-faint);
        }
        .panel-body { padding: 24px; }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px 22px 20px;
        }
        .stat-label {
            font-size: 13px;
            color: var(--ink-muted);
            margin: 0 0 14px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .stat-value {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 40px;
            line-height: 1;
            color: var(--ink);
            margin: 0 0 10px 0;
        }
        .stat-meta {
            font-size: 12px;
            color: var(--ink-faint);
            margin: 0;
        }
        .stat-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #c9c7c1;
            flex-shrink: 0;
        }
        .stat-dot.green { background: #5a9a7a; }
        .stat-dot.amber { background: #d4a84a; }
        .stat-dot.red { background: #cc7a6a; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 14px 20px;
            font-size: 14px;
            vertical-align: middle;
        }
        th {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-faint);
            border-bottom: 1px solid var(--line);
            background: #fcfcfa;
        }
        td {
            border-bottom: 1px solid var(--line-light);
            color: var(--ink);
        }
        tr:last-child td { border-bottom: none; }
        .td-muted { color: var(--ink-muted); }
        .td-strong { font-weight: 500; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }
        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .badge-green { background: #ecf4ef; color: #2f6a4f; }
        .badge-amber { background: #fbf5e6; color: #9a6b18; }
        .badge-red { background: #fbefed; color: #a44a3f; }
        .badge-gray { background: #f2f1ee; color: #666662; }
        .badge-blue { background: #eef3f7; color: #4f6f8f; }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        .field { min-width: 0; }
        .field.full { grid-column: 1 / -1; }
        .label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: var(--ink);
            margin-bottom: 8px;
        }
        .label .optional {
            color: var(--ink-faint);
            font-weight: 400;
        }
        .input, .select, .textarea {
            width: 100%;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink);
            background: #fcfcfa;
            border: 1px solid #d8d6cf;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .input, .select { height: 46px; }
        .textarea {
            padding: 12px 14px;
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }
        .input:focus, .select:focus, .textarea:focus {
            border-color: var(--moss);
            box-shadow: 0 0 0 4px rgba(46, 90, 75, 0.07);
        }
        .input::placeholder, .textarea::placeholder { color: #a9a8a3; }
        .field-error {
            margin-top: 7px;
            font-size: 13px;
            color: var(--danger);
        }
        .form-actions {
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid var(--line-light);
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Alerts */
        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
            border: 1px solid transparent;
        }
        .alert-success {
            background: #edf5f1;
            color: #2a5c49;
            border-color: #d6e7df;
        }
        .alert-error {
            background: var(--danger-soft);
            color: #8f3328;
            border-color: #f2d8d5;
        }

        /* Misc */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
            color: var(--ink-muted);
        }
        .empty-state-title {
            font-size: 16px;
            font-weight: 500;
            color: var(--ink);
            margin: 0 0 8px 0;
        }
        .empty-state p { margin: 0; font-size: 14px; line-height: 1.7; }
        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
        }
        .inline-form { display: inline; }
        .link-muted {
            font-size: 13px;
            color: var(--ink-muted);
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .link-muted:hover { color: var(--ink); }
        .section-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 24px;
        }
        .room-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .room-tile {
            padding: 16px;
            border: 1px solid var(--line-light);
            border-radius: 10px;
            background: #fcfcfa;
        }
        .room-tile-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }
        .room-tile-num {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            margin: 0;
        }
        .room-tile-name {
            font-size: 13px;
            color: var(--ink-muted);
            margin: 4px 0 0;
        }
        .room-tile-meta {
            font-size: 12px;
            color: var(--ink-faint);
        }

        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .section-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 860px) {
            .app { grid-template-columns: 1fr; }
            .sidebar {
                position: relative;
                height: auto;
                border-right: none;
                border-bottom: 1px solid var(--line);
                padding: 20px;
            }
            .sidebar-spacer { display: none; }
            .nav { flex-direction: row; flex-wrap: wrap; gap: 6px; }
            .sidebar-user {
                margin-top: 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }
            .sidebar-user-email { margin-bottom: 0; }
            .main { padding: 28px 20px 40px; }
        }
        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .page-title { font-size: 32px; }
            .room-grid { grid-template-columns: 1fr; }
            th, td { padding: 12px 14px; }
        }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-mark">N</div>
                <div class="sidebar-name">Maison Nova</div>
            </div>

            <p class="sidebar-label">Menu</p>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.5V21h13V9.5"/>
                    </svg>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('rooms.index') }}" class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 21V7l9-4 9 4v14"/><path d="M9 21v-6h6v6"/>
                    </svg>
                    <span>Chambres</span>
                </a>
                <a href="{{ route('reservations.index') }}" class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M8 2v4M16 2v4M3 9h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                    </svg>
                    <span>Réservations</span>
                </a>
            </nav>

            <div class="sidebar-spacer"></div>

            <div class="sidebar-user">
                <div>
                    <p class="sidebar-user-name">{{ auth()->user()->name }}</p>
                    <p class="sidebar-user-email">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                        </svg>
                        Se déconnecter
                    </button>
                </form>
            </div>
        </aside>

        <main class="main">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
