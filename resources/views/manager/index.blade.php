@php
    $dashboardBrand = 'DHYAS RENTAL';
    $dashboardTheme = 'dhyas';
    $dashboardRole = 'manager';
    $dashboardTitle = 'Business Performance';
    $dashboardDescription = 'Pantau kinerja operasional, kondisi rental, pelanggan, dan tindak lanjut manajerial.';
    $dashboardStats = [
        ['label' => 'Rental aktif', 'value' => $rental ?? 0, 'icon' => 'bx bx-timer'],
        ['label' => 'Rental selesai', 'value' => $history ?? 0, 'icon' => 'bx bx-check-circle'],
        ['label' => 'Rental bermasalah', 'value' => $problem ?? 0, 'icon' => 'bx bx-error-circle'],
        ['label' => 'Total pelanggan', 'value' => $customer ?? 0, 'icon' => 'bx bx-group']
    ];
    $dashboardShortcuts = [
        ['route' => 'manager.rental.index', 'label' => 'Rental', 'description' => 'Pantau aktivitas rental', 'icon' => 'bx bx-calendar-check'],
        ['route' => 'manager.pembayaran.index', 'label' => 'Pembayaran', 'description' => 'Pantau pembayaran', 'icon' => 'bx bx-wallet'],
        ['route' => 'manager.rental.report', 'label' => 'Laporan rental', 'description' => 'Analisis kinerja rental', 'icon' => 'bx bx-line-chart'],
        ['route' => 'manager.customer.index', 'label' => 'Pelanggan', 'description' => 'Kelola data pelanggan', 'icon' => 'bx bx-user']
    ];
    
@endphp

@extends('layouts.master')

@section('content')
    @include('role-dashboard')
@endsection
