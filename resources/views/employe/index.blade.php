@php
    $dashboardBrand = 'DHYAS RENTAL';
    $dashboardTheme = 'dhyas';
    $dashboardRole = 'employe';
    $dashboardTitle = 'Warehouse Operations';
    $dashboardDescription = 'Fokus pada kesiapan alat, perawatan, dan koordinasi pergerakan barang.';
    $dashboardStats = [
        [['Total item', $item ?? 0, 'bx bx-package'], ['Dalam perawatan', $maintenance ?? 0, 'bx bx-wrench'], ['Rental aktif', $rental ?? 0, 'bx bx-transfer'], ['Jatuh tempo ≤ 3 hari', $jumlah ?? 0, 'bx bx-alarm-exclamation']]
    ];
    $dashboardShortcuts = [
        ['route' => 'employe.item.index', 'label' => 'Data item', 'description' => 'Kelola alat dan nomor seri', 'icon' => 'bx bx-package'],
        ['route' => 'employe.acces', 'label' => 'Accessories', 'description' => 'Kelola persediaan accessories', 'icon' => 'bx bx-cube'],
        ['route' => 'employe.integration.incoming', 'label' => 'Permintaan masuk', 'description' => 'Proses permintaan barang', 'icon' => 'bx bx-log-in-circle'],
        ['route' => 'employe.integration.outgoing', 'label' => 'Permintaan keluar', 'description' => 'Pantau permintaan ke mitra', 'icon' => 'bx bx-log-out-circle']
    ];
    $dashboardNote = 'Prioritaskan ketersediaan alat, item yang sedang dirawat, dan permintaan transfer yang perlu diproses.';
@endphp

@extends('layouts.master')

@section('content')
    @include('role-dashboard')
@endsection
