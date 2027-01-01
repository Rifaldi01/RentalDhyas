@extends('layouts.app')
@section('content')
@php
    $dashboardRoleLabel = 'ADMIN / KASIR';
    $dashboardTitle = 'Service & Transaction Desk';
    $dashboardSubtitle = 'Pantau transaksi rental, pelanggan, dan tindak lanjut layanan dalam satu tampilan.';
    $dashboardActiveRentals = (int) ($rentalss ?? 0);
    $dashboardCompletedRentals = max(0, (int) ($history ?? 0) - $dashboardActiveRentals - (int) ($problem ?? 0));
    $dashboardIssueCount = (int) ($problem ?? 0);
    $dashboardMaintenanceCount = (int) ($maintenance ?? 0);
    $dashboardCustomers = (int) ($customer ?? 0);
    $dashboardTotalItems = (int) (($itemsByCategory ?? collect())->sum('total'));
    $dashboardAvailableItems = (int) (($itemsByCategory ?? collect())->sum('available'));
    $dashboardAttentionCount = (int) ($jumlah ?? 0);
    $dashboardDueLabel = 'Rental mendekati tanggal kembali';
    $dashboardIssueLabel = 'Rental perlu tindak lanjut';
    $dashboardMetrics = [
        ['label'=>'Rental aktif','value'=>$dashboardActiveRentals,'icon'=>'bi-calendar2-check','eyebrow'=>'OPERASIONAL'],
        ['label'=>'Total transaksi','value'=>(int) ($history ?? 0),'icon'=>'bi-receipt','eyebrow'=>'TRANSAKSI'],
        ['label'=>'Perlu tindak lanjut','value'=>$dashboardIssueCount,'icon'=>'bi-exclamation-circle','eyebrow'=>'PERHATIAN'],
        ['label'=>'Pelanggan','value'=>$dashboardCustomers,'icon'=>'bi-people','eyebrow'=>'PELANGGAN'],
    ];
    $dashboardActions = [
        ['route'=>'admin.rental.index','label'=>'Kelola transaksi rental','icon'=>'bi-receipt'],
        ['route'=>'admin.pembayaran.index','label'=>'Pembayaran','icon'=>'bi-cash-stack'],
        ['route'=>'admin.customer.index','label'=>'Data pelanggan','icon'=>'bi-person-lines-fill'],
    ];
@endphp
@include('dashboard.dhyas-overview')
@endsection
