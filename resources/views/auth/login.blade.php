<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Maison Nova</title>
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
            --line: #e3e1db;
            --line-light: #eceae5;
            --moss: #2e5a4b;
            --moss-dark: #23473b;
            --moss-soft: #e8efec;
            --danger: #b54a3c;
            --danger-soft: #fbefed;
            --radius: 10px;
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100%; }
        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: var(--paper);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }

        /* Left panel */
        .brand-panel {
            background: #1f3d35;
            color: #f3f1ec;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.055) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }
        .brand-panel::after {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.10);
            bottom: -120px;
            right: -100px;
            pointer-events: none;
        }
        .brand-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-mark {
            width: 38px;
            height: 38px;
            border: 1px solid rgba(243,241,236,0.35);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 20px;
            color: #f3f1ec;
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(243,241,236,0.92);
        }
        .brand-center {
            position: relative;
            z-index: 1;
            max-width: 440px;
            padding: 40px 0;
        }
        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(243,241,236,0.62);
            margin-bottom: 28px;
        }
        .brand-eyebrow::before {
            content: '';
            width: 32px;
            height: 1px;
            background: rgba(243,241,236,0.35);
        }
        .brand-heading {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(36px, 4.5vw, 56px);
            line-height: 1.12;
            font-weight: 400;
            margin: 0 0 24px 0;
            letter-spacing: -0.01em;
            color: #f6f4ef;
        }
        .brand-heading em {
            font-style: italic;
            color: #c9d8d1;
        }
        .brand-text {
            font-size: 16px;
            line-height: 1.75;
            color: rgba(243,241,236,0.72);
            margin: 0;
            max-width: 380px;
        }
        .brand-bottom {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }
        .brand-note {
            font-size: 13px;
            color: rgba(243,241,236,0.5);
            letter-spacing: 0.01em;
        }
        .brand-stats {
            display: flex;
            gap: 32px;
        }
        .brand-stat-label {
            display: block;
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(243,241,236,0.45);
            margin-bottom: 6px;
        }
        .brand-stat-value {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 22px;
            color: #f3f1ec;
        }

        /* Right panel */
        .form-panel {
            background: var(--paper);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 32px;
        }
        .form-wrap {
            width: 100%;
            max-width: 420px;
        }
        .form-header {
            margin-bottom: 36px;
        }
        .form-kicker {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--moss);
            margin: 0 0 16px 0;
        }
        .form-title {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 40px;
            line-height: 1.15;
            font-weight: 400;
            margin: 0 0 12px 0;
            color: var(--ink);
            letter-spacing: -0.01em;
        }
        .form-subtitle {
            font-size: 15px;
            line-height: 1.7;
            color: var(--ink-muted);
            margin: 0;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .alert-error {
            background: var(--danger-soft);
            color: #8f3328;
            border: 1px solid #f2d8d5;
        }

        .field { margin-bottom: 20px; }
        .label-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 8px;
        }
        .label {
            display: inline-block;
            font-size: 14px;
            font-weight: 500;
            color: var(--ink);
        }
        .input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            font-size: 15px;
            font-family: inherit;
            color: var(--ink);
            background: var(--white);
            border: 1px solid #d6d3cc;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .input::placeholder { color: #a8a7a2; }
        .input:hover { border-color: #9a9f96; }
        .input:focus {
            border-color: var(--moss);
            box-shadow: 0 0 0 4px rgba(46, 90, 75, 0.08);
        }
        .input.has-error {
            border-color: #d8a9a3;
            background: #fffafa;
        }
        .field-error {
            margin-top: 8px;
            font-size: 13px;
            color: var(--danger);
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .remember {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--ink-muted);
            cursor: pointer;
            user-select: none;
        }
        .remember input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin: 0;
            accent-color: var(--moss);
            cursor: pointer;
        }
        .meta-note {
            font-size: 13px;
            color: var(--ink-faint);
        }

        .btn-primary {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 8px;
            background: var(--moss);
            color: #f7f8f6;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.18s ease, transform 0.06s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-primary:hover { background: var(--moss-dark); }
        .btn-primary:active { transform: translateY(1px); }
        .btn-primary:focus-visible {
            outline: 2px solid var(--moss);
            outline-offset: 3px;
        }

        .form-footer {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
            font-size: 13px;
            line-height: 1.7;
            color: var(--ink-faint);
        }
        .form-footer strong {
            color: var(--ink-muted);
            font-weight: 500;
        }

        @media (max-width: 980px) {
            .page { grid-template-columns: 1fr; }
            .brand-panel {
                padding: 32px 28px;
                min-height: auto;
            }
            .brand-center { padding: 36px 0 28px; max-width: none; }
            .brand-heading { font-size: 42px; }
            .brand-stats { display: none; }
            .brand-panel::after { width: 260px; height: 260px; bottom: -80px; }
            .form-panel { padding: 36px 24px 48px; }
        }
        @media (max-width: 520px) {
            .brand-heading { font-size: 36px; }
            .form-title { font-size: 34px; }
            .form-meta { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="page">
        <aside class="brand-panel">
            <div class="brand-top">
                <div class="brand-mark">N</div>
                <div class="brand-name">Maison Nova</div>
            </div>

            <div class="brand-center">
                <p class="brand-eyebrow">Gestion hôtelière</p>
                <h1 class="brand-heading">Un accueil soigné,<br><em>une gestion sereine.</em></h1>
                <p class="brand-text">
                    Retrouvez vos chambres, vos réservations et l'activité du jour
                    dans un espace clair, pensé pour aller à l'essentiel.
                </p>
            </div>

            <div class="brand-bottom">
                <div class="brand-note">Espace réservé au personnel de l'établissement.</div>
                <div class="brand-stats">
                    <div class="brand-stat">
                        <span class="brand-stat-label">Chambres</span>
                        <span class="brand-stat-value">Au calme</span>
                    </div>
                    <div class="brand-stat">
                        <span class="brand-stat-label">Service</span>
                        <span class="brand-stat-value">Sur mesure</span>
                    </div>
                </div>
            </div>
        </aside>

        <main class="form-panel">
            <div class="form-wrap">
                <div class="form-header">
                    <p class="form-kicker">Espace de gestion</p>
                    <h2 class="form-title">Connexion</h2>
                    <p class="form-subtitle">Entrez vos identifiants pour accéder au tableau de bord.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    <div class="field">
                        <div class="label-row">
                            <label class="label" for="email">Adresse e-mail</label>
                        </div>
                        <input
                            class="input @error('email') has-error @enderror"
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="vous@maisonnova.fr"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="field">
                        <div class="label-row">
                            <label class="label" for="password">Mot de passe</label>
                        </div>
                        <input
                            class="input @error('password') has-error @enderror"
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="form-meta">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Se souvenir de moi</span>
                        </label>
                        <span class="meta-note">Accès sécurisé</span>
                    </div>

                    <button type="submit" class="btn-primary">
                        Se connecter
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <div class="form-footer">
                    <strong>Compte de démonstration</strong><br>
                    admin@maisonnova.fr &middot; password
                </div>
            </div>
        </main>
    </div>
</body>
</html>
