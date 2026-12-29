@php
    $dashboardBrand = 'DHYAS RENTAL';
    $dashboardTheme = 'dhyas';
    $dashboardRole = 'manager';
    $dashboardTitle = 'Business Performance';
    $dashboardDescription = 'Pantau kinerja operasional, kondisi rental, pelanggan, dan tindak lanjut manajerial.';
    $dashboardStats = [
        [['Rental aktif', $rental ?? 0, 'bx bx-timer'], ['Rental selesai', $history ?? 0, 'bx bx-check-circle'], ['Rental bermasalah', $problem ?? 0, 'bx bx-error-circle'], ['Total pelanggan', $customer ?? 0, 'bx bx-group']]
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
