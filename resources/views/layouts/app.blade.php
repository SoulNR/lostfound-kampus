<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#18181b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', 'Lost & Found Kampus')</title>
    <script>
        (function () {
            var saved = localStorage.getItem('lf_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <style>
        /* === shadcn/ui Zinc + Unified Blue Accent (90% Neutral / 10% Brand Blue) === */
        :root, [data-bs-theme="light"] {
            --lf-bg: #ffffff;
            --lf-subtle: #fafafa;
            --lf-surface: #ffffff;
            --lf-border: #e4e4e7;
            --lf-text: #09090b;
            --lf-muted: #71717a;
            --lf-primary: #2563eb;
            --lf-primary-hover: #1d4ed8;
            --lf-primary-fg: #ffffff;
            --lf-primary-soft: rgba(37, 99, 235, 0.08);
            --lf-hover: #f4f4f5;
            --lf-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
        }

        [data-bs-theme="dark"] {
            --lf-bg: #09090b;
            --lf-subtle: #111113;
            --lf-surface: #09090b;
            --lf-border: #27272a;
            --lf-text: #fafafa;
            --lf-muted: #a1a1aa;
            --lf-primary: #3b82f6;
            --lf-primary-hover: #2563eb;
            --lf-primary-fg: #ffffff;
            --lf-primary-soft: rgba(59, 130, 246, 0.14);
            --lf-hover: #27272a;
            --lf-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.35);
        }

        body {
            background-color: var(--lf-bg);
            color: var(--lf-text);
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.875rem;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .lf-logo-mark {
            background-color: var(--lf-primary);
            color: var(--lf-primary-fg);
        }

        /* Crisp shadcn Cards */
        .card {
            background-color: var(--lf-surface);
            border: 1px solid var(--lf-border);
            border-radius: 10px;
            box-shadow: var(--lf-shadow);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .card-hover:hover {
            border-color: var(--lf-muted);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--lf-border);
            font-weight: 600;
            color: var(--lf-text);
        }

        .item-card-img {
            height: 185px;
            object-fit: cover;
            background-color: var(--lf-subtle);
            border-top-left-radius: 9px;
            border-top-right-radius: 9px;
        }

        /* Unified Brand Blue Primary Buttons */
        .btn-primary, .btn-success {
            background-color: var(--lf-primary) !important;
            border-color: var(--lf-primary) !important;
            color: var(--lf-primary-fg) !important;
        }
        .btn-primary:hover, .btn-success:hover {
            background-color: var(--lf-primary-hover) !important;
            border-color: var(--lf-primary-hover) !important;
        }
        .btn-outline-primary, .btn-outline-secondary {
            border-color: var(--lf-border) !important;
            color: var(--lf-text) !important;
            background-color: transparent;
        }
        .btn-outline-primary:hover, .btn-outline-secondary:hover {
            background-color: var(--lf-hover) !important;
            color: var(--lf-text) !important;
        }

        .btn {
            border-radius: 7px;
            font-weight: 500;
            font-size: 0.84rem;
        }
        .form-control, .form-select {
            border-radius: 7px;
            border-color: var(--lf-border);
            background-color: var(--lf-bg);
            color: var(--lf-text);
            font-size: 0.875rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--lf-muted);
            box-shadow: 0 0 0 2px rgba(113, 113, 122, 0.2);
            background-color: var(--lf-bg);
            color: var(--lf-text);
        }
        .form-select {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Top Navbar (shadcn header style) */
        .navbar-shadcn {
            background-color: var(--lf-bg);
            border-bottom: 1px solid var(--lf-border);
        }
        .navbar-shadcn .nav-link {
            color: var(--lf-muted);
            font-weight: 500;
            border-radius: 6px;
            padding: 0.4rem 0.75rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .navbar-shadcn .nav-link:hover {
            color: var(--lf-text);
            background-color: var(--lf-hover);
        }
        .navbar-shadcn .nav-link.active {
            color: var(--lf-primary);
            background-color: var(--lf-primary-soft);
            font-weight: 600;
        }

        .navbar-toggler {
            border: 1px solid var(--lf-border);
            border-radius: 6px;
            padding: 0.3rem 0.5rem;
        }
        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px var(--lf-hover);
            outline: none;
        }
        .navbar-toggler-icon {
            width: 1.15em;
            height: 1.15em;
        }

        /* Admin Left Sidebar (shadcn Dashboard example style) */
        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .admin-sidebar {
            width: 264px;
            background-color: var(--lf-subtle);
            border-right: 1px solid var(--lf-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .admin-sidebar .brand {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid var(--lf-border);
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--lf-text);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .admin-sidebar .nav-link {
            color: var(--lf-muted);
            font-weight: 500;
            border-radius: 6px;
            padding: 0.48rem 0.75rem;
            margin: 0.1rem 0.65rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .admin-sidebar .nav-link:hover {
            background-color: var(--lf-hover);
            color: var(--lf-text);
        }
        .admin-sidebar .nav-link.active {
            background-color: var(--lf-primary-soft);
            color: var(--lf-primary);
            font-weight: 600;
        }
        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background-color: var(--lf-bg);
        }
        .admin-topbar {
            background-color: var(--lf-bg);
            border-bottom: 1px solid var(--lf-border);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Tables (shadcn clean table) */
        .table {
            color: var(--lf-text);
        }
        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--lf-muted);
            font-weight: 500;
            background-color: var(--lf-subtle);
            border-bottom: 1px solid var(--lf-border);
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
        .table td {
            border-color: var(--lf-border);
        }

        .lf-footer {
            background-color: var(--lf-bg);
            border-top: 1px solid var(--lf-border);
            color: var(--lf-muted);
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Desktop readability & proportional layout scaling */
        @media (min-width: 992px) {
            body {
                font-size: 0.96rem;
            }
            .btn {
                font-size: 0.9rem;
            }
            .form-control, .form-select {
                font-size: 0.94rem;
                padding: 0.52rem 0.8rem;
            }
            .item-card-img {
                height: 220px;
            }
            .table thead th {
                font-size: 0.8rem;
            }
            .admin-sidebar {
                width: 276px;
            }
            .admin-sidebar .nav-link {
                font-size: 0.9375rem;
                padding: 0.55rem 0.85rem;
            }
            .admin-main > main {
                padding: 1.75rem 2.25rem !important;
            }
        }
        @media (min-width: 1200px) {
            .container {
                max-width: 94%;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        @media (min-width: 1600px) {
            .container {
                max-width: 1640px;
            }
        }

        @media (max-width: 991.98px) {
            .admin-sidebar { display: none; }
        }
        @media (min-width: 992px) {
            .border-lg-0 { border-top: 0 !important; }
        }
        @media print {
            @page { size: A4 portrait; margin: 15mm; }
            .admin-sidebar, .admin-topbar, .navbar, footer, .no-print { display: none !important; }
            body { background: #fff !important; color: #000 !important; font-size: 12px; }
            .card { box-shadow: none; border: 1px solid #d4d4d8; }
            .table, .table th, .table td, .badge {
                color: #000 !important;
                background-color: transparent !important;
                border-color: #cbd5e1 !important;
            }
            .table thead th {
                background-color: #f4f4f5 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    @hasSection('admin_layout')
        <div class="admin-shell">
            @yield('sidebar')
            <div class="admin-main">
                @yield('topbar')
                <main class="p-4 flex-grow-1">
                    @include('partials.alerts')
                    @yield('content')
                </main>
                <footer class="lf-footer py-3 px-4 small">
                    &copy; {{ date('Y') }} Lost &amp; Found Kampus &mdash; Kelompok 5 S7C UNINDRA
                </footer>
            </div>
        </div>
    @else
        @yield('navbar')
        <main class="pb-5 flex-grow-1">
            <div class="container">
                @include('partials.alerts')
            </div>
            @yield('content')
        </main>
        <footer class="lf-footer py-3 mt-auto">
            <div class="container text-center small">
                &copy; {{ date('Y') }} Sistem Pengelolaan Barang Hilang &amp; Ditemukan Kampus &mdash; Kelompok 5 S7C UNINDRA
            </div>
        </footer>
    @endif

    {{-- Global Modern Confirmation Modal --}}
    <div class="modal fade" id="lfConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-semibold" id="lfConfirmTitle">Konfirmasi Tindakan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted pt-2" id="lfConfirmMessage">
                    Apakah Anda yakin ingin melanjutkan?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary btn-sm" id="lfConfirmBtn">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Non-intrusive PWA Install Banner --}}
    <div id="lfPwaBanner" class="card shadow-lg position-fixed d-none no-print"
         style="bottom:16px;right:16px;left:16px;max-width:350px;margin-left:auto;z-index:1060;">
        <div class="card-body p-3 d-flex align-items-center gap-3">
            @include('partials.logo', ['size' => 38])
            <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold small">Pasang Lost &amp; Found</div>
                <div class="text-muted" style="font-size:0.74rem;">Akses cepat seperti aplikasi di HP &amp; Desktop.</div>
            </div>
            <div class="d-flex flex-column gap-1 flex-shrink-0">
                <button type="button" id="lfPwaInstallBtn" class="btn btn-primary btn-sm px-2 py-1" style="font-size:0.74rem;">Pasang</button>
                <button type="button" id="lfPwaDismissBtn" class="btn btn-link btn-sm text-muted p-0 text-decoration-none" style="font-size:0.72rem;">Nanti</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function updateThemeIcons(theme) {
            document.querySelectorAll('[data-theme-icon]').forEach(function (el) {
                el.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
            });
            document.querySelectorAll('[data-theme-switch]').forEach(function (el) {
                el.checked = (theme === 'dark');
            });
        }
        function toggleTheme() {
            var current = document.documentElement.getAttribute('data-bs-theme') || 'light';
            var next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('lf_theme', next);
            updateThemeIcons(next);
        }
        document.addEventListener('DOMContentLoaded', function () {
            updateThemeIcons(document.documentElement.getAttribute('data-bs-theme') || 'light');
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            }

            var pendingForm = null;
            var modalEl = document.getElementById('lfConfirmModal');
            var modalObj = modalEl ? new bootstrap.Modal(modalEl) : null;
            document.querySelectorAll('form[data-confirm]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    pendingForm = form;
                    document.getElementById('lfConfirmMessage').textContent = form.dataset.confirm;
                    var btn = document.getElementById('lfConfirmBtn');
                    btn.className = 'btn btn-sm ' + (form.dataset.confirmBtn || 'btn-primary');
                    modalObj.show();
                });
            });
            document.getElementById('lfConfirmBtn')?.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.dataset.confirmed = '1';
                    modalObj.hide();
                    pendingForm.submit();
                }
            });

            var deferredPrompt = null;
            var pwaBanner = document.getElementById('lfPwaBanner');
            var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            var dismissedAt = parseInt(localStorage.getItem('lf_pwa_dismissed_at') || '0', 10);
            var sevenDaysMs = 7 * 24 * 60 * 60 * 1000;

            window.addEventListener('beforeinstallprompt', function (e) {
                e.preventDefault();
                deferredPrompt = e;
                if (!isStandalone && (Date.now() - dismissedAt > sevenDaysMs)) {
                    pwaBanner.classList.remove('d-none');
                }
            });
            document.getElementById('lfPwaInstallBtn')?.addEventListener('click', function () {
                if (!deferredPrompt) return;
                pwaBanner.classList.add('d-none');
                deferredPrompt.prompt();
                deferredPrompt.userChoice.finally(function () { deferredPrompt = null; });
            });
            document.getElementById('lfPwaDismissBtn')?.addEventListener('click', function () {
                localStorage.setItem('lf_pwa_dismissed_at', String(Date.now()));
                pwaBanner.classList.add('d-none');
            });
        });
    </script>
</body>
</html>
