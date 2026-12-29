<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0e2a43">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'Dhyas Rental') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/dhyas-theme.css') }}?v=2">
    @stack('styles')
</head>
<body class="app-body">
<div class="app-shell {{ auth()->check() ? '' : 'guest-shell' }}">
    @auth
        @php
            $user = auth()->user();
            $isSuperAdmin = $user->hasRole('superAdmin');
            $isManager = $user->hasRole('manager');
            $isAdmin = $user->hasRole('admin');
            $isEmploye = $user->hasRole('employe');
            $customerRoute = $isSuperAdmin ? 'superadmin.customer.index' : ($isManager ? 'manager.customer.index' : ($isAdmin ? 'admin.customer.index' : null));
            $rentalRoute = $isSuperAdmin ? 'superadmin.rental.index' : ($isManager ? 'manager.rental.index' : ($isAdmin ? 'admin.rental.index' : ($isEmploye ? 'employe.rental' : null)));
            $problemRoute = $isSuperAdmin ? 'rental.problems' : ($isManager ? 'manager.rental.problems' : ($isAdmin ? 'admin.rental.problems' : null));
            $maintenanceRoute = $isSuperAdmin ? 'mainten.index' : ($isManager ? 'manager.mainten.index' : ($isAdmin ? 'admin.mainten.index' : ($isEmploye ? 'employe.mainten' : null)));
            $serviceRoute = $isSuperAdmin ? 'superadmin.service.index' : ($isManager ? 'manager.service.index' : ($isAdmin ? 'admin.service.index' : null));
            $accessoryRoute = $isSuperAdmin ? 'superadmin.acces.index' : ($isManager ? 'manager.acces.index' : ($isAdmin ? 'admin.acces.index' : ($isEmploye ? 'employe.acces' : null)));
            $itemRoute = $isSuperAdmin ? 'superadmin.item.index' : ($isManager ? 'manager.item.index' : ($isAdmin ? 'admin.item.index' : 'employe.item.index'));
            $categoryRoute = $isSuperAdmin ? 'superadmin.cat.index' : ($isAdmin ? 'admin.cat.index' : null);
            $reportRoute = $isSuperAdmin ? 'rental.report' : ($isManager ? 'manager.rental.report' : ($isAdmin ? 'admin.rental.report' : null));
            $userManagementRoute = $isSuperAdmin ? 'superadmin.account.index' : null;
            $dashboardRoute = $isSuperAdmin ? 'superadmin.dashboard' : ($isManager ? 'manager.dashboard' : ($isAdmin ? 'admin.dashboard' : 'dashboard'));
        @endphp
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        <aside class="sidebar" id="appSidebar" aria-label="Navigasi utama">
            <a href="{{ route($dashboardRoute) }}" class="brand"><span class="brand-logo-wrap"><img src="{{ asset('logo/logo-dhyas.png') }}" alt="Logo Dhyas" class="brand-logo"></span><span class="brand-copy"><strong>DHYAS</strong><small>RENTAL & ASSET OPERATIONS</small></span></a>
            <div class="sidebar-label">WORKSPACE</div>
            <nav class="sidebar-nav" aria-label="Menu aplikasi">
                <a href="{{ route($dashboardRoute) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a>

                @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin', 'employe']))
                    <details class="sidebar-group" {{ request()->routeIs('superadmin.customer.*', 'manager.customer.*', 'admin.customer.*', 'superadmin.rental.*', 'manager.rental.*', 'admin.rental.*', 'employe.rental*', 'rental.problems', 'manager.rental.problems', 'admin.rental.problems') ? 'open' : '' }}>
                        <summary class="sidebar-group-toggle"><i class="bi bi-calendar2-check"></i><span>Rental</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                        <div class="sidebar-submenu">
                            @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                                <a href="{{ $customerRoute && Route::has($customerRoute) ? route($customerRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.customer.*', 'manager.customer.*', 'admin.customer.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Data Customer</span></a>
                            @endif
                            <a href="{{ $rentalRoute && Route::has($rentalRoute) ? route($rentalRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.rental.*', 'manager.rental.*', 'admin.rental.*', 'employe.rental*') ? 'active' : '' }}"><i class="bi bi-clipboard2-check"></i><span>Data Rental</span></a>
                            @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                                <a href="{{ $problemRoute && Route::has($problemRoute) ? route($problemRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('rental.problems', 'manager.rental.problems', 'admin.rental.problems') ? 'active' : '' }}"><i class="bi bi-exclamation-diamond"></i><span>Kendala Rental</span></a>
                            @endif
                        </div>
                    </details>

                    @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                        <details class="sidebar-group" {{ request()->routeIs('mainten.*', 'manager.mainten.*', 'admin.mainten.*', 'employe.mainten*', 'maintenance-accessories.*', 'superadmin.service.*', 'manager.service.*', 'admin.service.*') ? 'open' : '' }}>
                            <summary class="sidebar-group-toggle"><i class="bi bi-tools"></i><span>Maintenance & Service</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                            <div class="sidebar-submenu">
                                <a href="{{ $maintenanceRoute && Route::has($maintenanceRoute) ? route($maintenanceRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('mainten.*', 'manager.mainten.*', 'admin.mainten.*', 'employe.mainten*') ? 'active' : '' }}"><i class="bi bi-tools"></i><span>Maintenance Item</span></a>
                                @if(Route::has('maintenance-accessories.index'))
<a href="{{ route('maintenance-accessories.index') }}" class="sidebar-link {{ request()->routeIs('maintenance-accessories.*') ? 'active' : '' }}"><i class="bi bi-wrench-adjustable"></i><span>Maintenance Accessories</span></a>
@endif
                                <a href="{{ $serviceRoute && Route::has($serviceRoute) ? route($serviceRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.service.*', 'manager.service.*', 'admin.service.*') ? 'active' : '' }}"><i class="bi bi-gear-wide-connected"></i><span>Data Service</span></a>
                            </div>
                        </details>
                    @endif
                @endif

                <details class="sidebar-group" {{ request()->routeIs('superadmin.acces.*', 'manager.acces.*', 'admin.acces.*', 'employe.acces*', 'superadmin.item.*', 'manager.item.*', 'admin.item.*', 'employe.item.*', 'superadmin.cat.*', 'admin.cat.*', 'stock-movements.*', 'transfers.*', 'rental-divisi.*', 'divisions.*') ? 'open' : '' }}>
                    <summary class="sidebar-group-toggle"><i class="bi bi-boxes"></i><span>Inventaris & Stok</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                    <div class="sidebar-submenu">
                        <a href="{{ $accessoryRoute && Route::has($accessoryRoute) ? route($accessoryRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.acces.*', 'manager.acces.*', 'admin.acces.*', 'employe.acces*') ? 'active' : '' }}"><i class="bi bi-boxes"></i><span>Data Accessories</span></a>
                        @if(Route::has('stock-movements.index'))
<a href="{{ route('stock-movements.index') }}" class="sidebar-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Riwayat Stok</span></a>
@endif
                        <a href="{{ $itemRoute && Route::has($itemRoute) ? route($itemRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.item.*', 'manager.item.*', 'admin.item.*', 'employe.item.*') ? 'active' : '' }}"><i class="bi bi-upc-scan"></i><span>Data Item</span></a>
                        @if(Route::has('transfers.index'))
<a href="{{ route('transfers.index') }}" class="sidebar-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i><span>Transfer Stok</span></a>
@endif
                        @if(Route::has('rental-divisi.index'))
<a href="{{ route('rental-divisi.index') }}" class="sidebar-link {{ request()->routeIs('rental-divisi.*') ? 'active' : '' }}"><i class="bi bi-building-check"></i><span>Peminjaman Divisi</span></a>
@endif
                        @if(Route::has('divisions.index'))
<a href="{{ route('divisions.index') }}" class="sidebar-link {{ request()->routeIs('divisions.*') ? 'active' : '' }}"><i class="bi bi-building"></i><span>Divisi</span></a>
@endif
                        <a href="{{ $categoryRoute && Route::has($categoryRoute) ? route($categoryRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.cat.*', 'admin.cat.*') ? 'active' : '' }}"><i class="bi bi-tags"></i><span>Kategori</span></a>
                    </div>
                </details>

                @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                    <details class="sidebar-group" {{ request()->routeIs('banks.*', 'rental.report', 'manager.rental.report', 'admin.rental.report') ? 'open' : '' }}>
                        <summary class="sidebar-group-toggle"><i class="bi bi-graph-up-arrow"></i><span>Laporan & Keuangan</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                        <div class="sidebar-submenu">
                            @if(Route::has('banks.index'))
<a href="{{ route('banks.index') }}" class="sidebar-link {{ request()->routeIs('banks.*') ? 'active' : '' }}"><i class="bi bi-bank"></i><span>Data Bank</span></a>
@endif
                            <a href="{{ $reportRoute && Route::has($reportRoute) ? route($reportRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('rental.report', 'manager.rental.report', 'admin.rental.report') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i><span>Laporan</span></a>
                        </div>
                    </details>
                @endif

                @if(auth()->user()->hasAnyRole(['superAdmin', 'manager']))
                    <details class="sidebar-group" {{ request()->routeIs('superadmin.account.*') ? 'open' : '' }}>
                        <summary class="sidebar-group-toggle"><i class="bi bi-sliders"></i><span>Manajemen</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                        <div class="sidebar-submenu">
                            @if(auth()->user()->hasRole('superAdmin'))
                                <a href="{{ $userManagementRoute && Route::has($userManagementRoute) ? route($userManagementRoute) : '#' }}" class="sidebar-link {{ request()->routeIs('superadmin.account.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i><span>Manajemen Pengguna</span></a>
                            @endif
                            @if(auth()->user()->hasRole('superAdmin'))
                                <a href="{{ route('superadmin.integrations.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.integrations.*') ? 'active' : '' }}"><i class="bi bi-plug"></i><span>Integrasi Antar Aplikasi</span></a>
                            @endif
                        </div>
                    </details>
                @endif
            </nav>
            <div class="sidebar-bottom">
                <div class="support-card"><span class="support-icon"><i class="bi bi-shield-check"></i></span><strong>Data tetap aman</strong><p>Aktivitas stok dirancang dengan riwayat dan jejak audit.</p></div>
                <div class="sidebar-user"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit" title="Keluar"><i class="bi bi-box-arrow-right"></i></button></form></div>
            </div>
        </aside>
    @endauth
    <main class="main-area {{ auth()->check() ? '' : 'guest-main' }}">
        @auth
            <header class="topbar">
                <button class="sidebar-toggle-button" id="sidebarToggle" type="button" aria-label="Kecilkan sidebar" aria-controls="appSidebar" aria-expanded="true" title="Kecilkan / lebarkan sidebar"><i class="bi bi-layout-sidebar-inset"></i></button>
                <div class="breadcrumb-line"><span>Workspace</span><i class="bi bi-chevron-right"></i><strong>@yield('breadcrumb', 'Dashboard')</strong></div>
                <div class="topbar-right">
                    @if(Route::has('notifications.index'))
                        <a href="{{ route('notifications.index') }}" class="topbar-date position-relative text-decoration-none" title="Notifikasi"><i class="bi bi-bell"></i> Notifikasi @if(auth()->user()->unreadNotifications()->count())<span class="badge text-bg-danger">{{ auth()->user()->unreadNotifications()->count() }}</span>@endif</a>
                    @endif
                    <span class="system-status"><span></span> Sistem aktif</span>
                    <div class="topbar-date"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d F Y') }}</div>
                    <details class="topbar-profile">
                        <summary class="topbar-profile-trigger" aria-label="Buka menu profil">
                            @if(auth()->user()->image)
                                <img src="{{ asset('images/profile/' . auth()->user()->image) }}" alt="Foto profil" class="topbar-profile-image">
                            @else
                                <span class="topbar-profile-fallback">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="topbar-profile-name">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down"></i>
                        </summary>
                        <div class="topbar-profile-menu">
                            <div class="topbar-profile-heading">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->email }}</small>
                            </div>
                            <a href="{{ route('profile.self.edit') }}"><i class="bi bi-person-gear"></i> Edit Profile</a>
                            <a href="{{ route('guide.usage') }}"><i class="bi bi-book-half"></i> Panduan Penggunaan</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>
        @endauth
        <div class="page-content {{ auth()->check() ? '' : 'guest-content' }}">
            @if(session('status'))<div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>@endif
            @yield('content')
        </div>
        @auth
            <footer class="app-footer"><span>© {{ date('Y') }} Dhyas</span><span>Rental & Asset Operations</span></footer>
        @endauth
    </main>
</div>
@stack('scripts')
<script>
(function () {
    function initDhyasSidebar() {
        const shell = document.querySelector('.app-shell');
        const sidebar = document.getElementById('appSidebar');
        const toggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!shell || !sidebar || !toggle || toggle.dataset.sidebarBound === '1') return;
        toggle.dataset.sidebarBound = '1';

        const mobile = () => window.matchMedia('(max-width: 760px)').matches;
        const setMobileOpen = (open) => {
            sidebar.classList.toggle('sidebar-open', open);
            backdrop?.classList.toggle('is-visible', open);
            document.body.classList.toggle('sidebar-visible', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        };

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            if (mobile()) {
                setMobileOpen(!sidebar.classList.contains('sidebar-open'));
                return;
            }
            const collapsed = shell.classList.toggle('sidebar-collapsed');
            toggle.setAttribute('aria-expanded', String(!collapsed));
            toggle.setAttribute('aria-label', collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
            toggle.title = collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar';
        });

        backdrop?.addEventListener('click', () => setMobileOpen(false));
        sidebar.querySelectorAll('.sidebar-group > summary').forEach((summary) => {
            summary.addEventListener('click', function (event) {
                if (!shell.classList.contains('sidebar-collapsed') || mobile()) return;
                event.preventDefault();
                const group = this.parentElement;
                const opening = !group.open;
                sidebar.querySelectorAll('.sidebar-group[open]').forEach((other) => {
                    if (other !== group) other.open = false;
                });
                group.open = opening;
            });
        });

        sidebar.querySelectorAll('.sidebar-group').forEach((group) => {
            group.addEventListener('toggle', function () {
                if (!shell.classList.contains('sidebar-collapsed') || mobile() || !group.open) return;
                sidebar.querySelectorAll('.sidebar-group[open]').forEach((other) => {
                    if (other !== group) other.open = false;
                });
            });
        });

        window.addEventListener('resize', () => {
            if (!mobile()) setMobileOpen(false);
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDhyasSidebar, { once: true });
    } else {
        initDhyasSidebar();
    }
})();
</script>
</body>
</html>
