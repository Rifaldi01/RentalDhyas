@extends('layouts.app')
@section('content')
@php
    $dashboardRoleLabel = 'SUPER ADMIN';
    $dashboardTitle = 'Operations Command Center';
    $dashboardSubtitle = 'Pengawasan menyeluruh atas transaksi, inventaris, pelanggan, dan integrasi aplikasi.';
    $dashboardActiveRentals = (int) ($rental ?? 0);
    $dashboardCompletedRentals = (int) ($history ?? 0);
    $dashboardIssueCount = (int) ($problem ?? 0);
    $dashboardMaintenanceCount = (int) ($maintenance ?? 0);
    $dashboardCustomers = (int) ($customer ?? 0);
    $dashboardTotalItems = (int) (($itemsByCategory ?? collect())->sum('total'));
    $dashboardAvailableItems = (int) (($itemsByCategory ?? collect())->sum('available'));
    $dashboardAttentionCount = (int) ($jumlah ?? 0);
    $dashboardDueLabel = 'Rental mendekati tanggal kembali';
    $dashboardIssueLabel = 'Rental bermasalah';
    $dashboardMetrics = [
        ['label'=>'Rental aktif','value'=>$dashboardActiveRentals,'icon'=>'bi-calendar2-check','eyebrow'=>'OPERASIONAL'],
        ['label'=>'Rental selesai','value'=>$dashboardCompletedRentals,'icon'=>'bi-check2-circle','eyebrow'=>'RIWAYAT'],
        ['label'=>'Rental bermasalah','value'=>$dashboardIssueCount,'icon'=>'bi-exclamation-circle','eyebrow'=>'PERHATIAN'],
        ['label'=>'Pelanggan','value'=>$dashboardCustomers,'icon'=>'bi-people','eyebrow'=>'PELANGGAN'],
    ];
    $dashboardActions = [
        ['route'=>'superadmin.integrations.index','label'=>'Integrasi aplikasi','icon'=>'bi-diagram-3'],
        ['route'=>'superadmin.account.index','label'=>'Manajemen pengguna','icon'=>'bi-people'],
        ['route'=>'superadmin.rental.index','label'=>'Seluruh transaksi','icon'=>'bi-clipboard-data'],
    ];
@endphp
@include('dashboard.dhyas-overview')
@endsection
