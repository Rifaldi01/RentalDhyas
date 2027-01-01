@extends('layouts.app')
@section('content')
@php
    $dashboardRoleLabel = 'MANAGER';
    $dashboardTitle = 'Management Performance Hub';
    $dashboardSubtitle = 'Pantau performa operasional, kondisi aset, dan prioritas tindak lanjut bisnis rental.';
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
        ['route'=>'manager.rental.index','label'=>'Monitoring rental','icon'=>'bi-clipboard-data'],
        ['route'=>'manager.rental.report','label'=>'Laporan performa','icon'=>'bi-graph-up'],
        ['route'=>'manager.pembayaran.index','label'=>'Kontrol pembayaran','icon'=>'bi-cash-stack'],
    ];
@endphp
@include('dashboard.dhyas-overview')
@endsection
