@extends('layouts.master')

{{-- Kompatibilitas untuk halaman lama: seluruh navigasi tetap berasal dari layouts.master. --}}
@push('head')
    @stack('styles')
@endpush

@push('js')
    @stack('scripts')
@endpush
