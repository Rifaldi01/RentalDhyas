@php
    $dashboardBrand = 'DHYAS RENTAL';
    $dashboardTheme = 'dhyas';
    $dashboardRole = 'admin';
    $dashboardTitle = 'Pusat Transaksi';
    $dashboardDescription = 'Kelola transaksi rental, pelanggan, pembayaran, dan tindak lanjut harian.';
    $dashboardStats = [
        ['label' => 'Rental aktif', 'value' => $rentalss ?? 0, 'icon' => 'bx bx-timer'],
        ['label' => 'Riwayat rental', 'value' => $history ?? 0, 'icon' => 'bx bx-history'],
        ['label' => 'Rental bermasalah', 'value' => $problem ?? 0, 'icon' => 'bx bx-error-circle'],
        ['label' => 'Total pelanggan', 'value' => $customer ?? 0, 'icon' => 'bx bx-user']
    ];
    $dashboardShortcuts = [
        ['route' => 'admin.rental.index', 'label' => 'Rental', 'description' => 'Kelola transaksi rental', 'icon' => 'bx bx-calendar-check'],
        ['route' => 'admin.pembayaran.index', 'label' => 'Pembayaran', 'description' => 'Pantau pembayaran pelanggan', 'icon' => 'bx bx-wallet'],
        ['route' => 'admin.customer.index', 'label' => 'Pelanggan', 'description' => 'Data pelanggan', 'icon' => 'bx bx-group'],
        ['route' => 'admin.rental.report', 'label' => 'Laporan', 'description' => 'Lihat laporan rental', 'icon' => 'bx bx-file']
    ];
    
@endphp

@extends('layouts.master')

@section('content')
    @include('role-dashboard')
@endsection
