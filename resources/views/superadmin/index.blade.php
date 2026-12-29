@php
    $dashboardBrand = 'DHYAS RENTAL';
    $dashboardTheme = 'dhyas';
    $dashboardRole = 'superadmin';
    $dashboardTitle = 'System Command Center';
    $dashboardDescription = 'Ikhtisar sistem, aktivitas rental, kondisi persediaan, dan akses administrasi utama.';
    $dashboardStats = [
        [['Rental aktif', $rental ?? 0, 'bx bx-timer'], ['Rental selesai', $history ?? 0, 'bx bx-check-circle'], ['Rental bermasalah', $problem ?? 0, 'bx bx-error-circle'], ['Total pelanggan', $customer ?? 0, 'bx bx-group']]
    ];
    $dashboardShortcuts = [
        ['route' => 'superadmin.integrations.index', 'label' => 'Integrasi aplikasi', 'description' => 'Pantau koneksi mitra', 'icon' => 'bx bx-git-branch'],
        ['route' => 'superadmin.account.index', 'label' => 'Pengguna', 'description' => 'Kelola akun sistem', 'icon' => 'bx bx-user-plus'],
        ['route' => 'superadmin.rental.index', 'label' => 'Data rental', 'description' => 'Seluruh aktivitas rental', 'icon' => 'bx bx-calendar-check'],
        ['route' => 'superadmin.customer.index', 'label' => 'Pelanggan', 'description' => 'Data pelanggan', 'icon' => 'bx bx-group']
    ];
    $dashboardNote = 'Gunakan menu integrasi untuk memeriksa koneksi antar aplikasi dan menu pengguna untuk administrasi akun.';
@endphp

@extends('layouts.master')

@section('content')
    @include('role-dashboard')
@endsection
