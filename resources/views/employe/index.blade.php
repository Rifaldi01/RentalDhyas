@extends('layouts.app')
@section('content')
@php
    $dashboardRoleLabel = 'GUDANG';
    $dashboardTitle = 'Warehouse & Asset Control';
    $dashboardSubtitle = 'Pantau kesiapan unit, pemeliharaan, pengiriman, dan pengembalian barang rental.';
    $dashboardActiveRentals = (int) ($rental ?? 0);
    $dashboardCompletedRentals = (int) ($history ?? 0);
    $dashboardIssueCount = (int) ($problem ?? 0);
    $dashboardMaintenanceCount = (int) ($maintenance ?? 0);
    $dashboardCustomers = (int) ($customer ?? 0);
    $dashboardTotalItems = (int) ($item ?? 0);
    $dashboardAvailableItems = (int) (($itemsByCategory ?? collect())->sum('available'));
    $dashboardAttentionCount = (int) ($jumlah ?? 0);
    $dashboardDueLabel = 'Rental mendekati tanggal kembali';
    $dashboardIssueLabel = 'Rental perlu pemeriksaan';
    $dashboardMetrics = [
        ['label'=>'Total item','value'=>$dashboardTotalItems,'icon'=>'bi-box-seam','eyebrow'=>'INVENTARIS'],
        ['label'=>'Unit perawatan','value'=>$dashboardMaintenanceCount,'icon'=>'bi-tools','eyebrow'=>'KONDISI ASET'],
        ['label'=>'Rental aktif','value'=>$dashboardActiveRentals,'icon'=>'bi-truck','eyebrow'=>'PENGIRIMAN'],
        ['label'=>'Segera kembali','value'=>$dashboardAttentionCount,'icon'=>'bi-arrow-return-left','eyebrow'=>'PENGEMBALIAN'],
    ];
    $dashboardActions = [
        ['route'=>'employe.item.index','label'=>'Daftar item','icon'=>'bi-upc-scan'],
        ['route'=>'employe.acces','label'=>'Accessories','icon'=>'bi-boxes'],
        ['route'=>'employe.integration.incoming','label'=>'Permintaan stok masuk','icon'=>'bi-box-arrow-in-down'],
        ['route'=>'employe.integration.outgoing','label'=>'Pengiriman barang','icon'=>'bi-truck'],
    ];
@endphp
@include('dashboard.dhyas-overview')
@endsection
