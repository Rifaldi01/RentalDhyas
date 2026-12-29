@extends('layouts.master')

{{-- Wrapper kompatibilitas untuk halaman yang masih menggunakan layouts.app.
     Navigasi utama (sidebar dan navbar) sepenuhnya disediakan layouts.master. --}}
@push('head')
    @stack('styles')
@endpush

@section('content')
    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>
    @endif

    @yield('content')
@endsection

@push('js')
    @stack('scripts')
@endpush
