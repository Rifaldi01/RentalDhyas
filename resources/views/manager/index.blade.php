@extends('layouts.master')
@section('content')
<style>

 .role-home{--ink:#0e2a43;--accent:#59aafe;--wash:#eaf5ff;--line:#dceaf6;font-family:'DM Sans',sans-serif;color:#18344b}
 .role-home .hero{background:linear-gradient(120deg,#0e2a43 0%,#174b70 58%,#59aafe 125%);border-radius:24px;padding:30px;color:white;position:relative;overflow:hidden}
 .role-home .hero:after{content:"";position:absolute;width:310px;height:310px;border:1px solid #ffffff35;border-radius:50%;right:-80px;top:-180px;box-shadow:0 0 0 38px #ffffff0c,0 0 0 78px #ffffff0a}
 .role-home .hero-kicker{letter-spacing:.2em;font-size:10px;font-weight:800;color:#a9d8ff}.role-home h1{font:800 clamp(25px,3vw,36px) 'Manrope',sans-serif;color:white;margin:10px 0}.role-home .hero p{color:#d7eaff;max-width:620px;margin:0}
 .role-home .metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:18px 0}.role-home .metric{background:white;border:1px solid var(--line);border-radius:17px;padding:18px;box-shadow:0 8px 24px #0e2a4309}.role-home .metric-icon{width:39px;height:39px;border-radius:12px;background:#e8f4ff;color:#1678bd;display:grid;place-items:center;font-size:18px;margin-bottom:14px}.role-home .metric-label{font-size:12px;color:#71869a}.role-home .metric-value{font:800 28px 'Manrope';color:#0e2a43;margin-top:4px}
 .role-home .lower{display:grid;grid-template-columns:1.3fr .7fr;gap:16px}.role-home .panel{background:white;border:1px solid var(--line);border-radius:18px;padding:21px}.role-home .panel h2{font:800 16px 'Manrope';color:#0e2a43;margin:0 0 5px}.role-home .panel-sub{font-size:12px;color:#8395a5;margin-bottom:17px}.role-home .action-link{display:flex;align-items:center;gap:12px;padding:13px 2px;border-bottom:1px solid #edf3f8;color:#23435d;text-decoration:none;font-size:13px;font-weight:650}.role-home .action-link:last-child{border:0}.role-home .action-link>i:first-child{font-size:18px;color:#2389d1}
 
.role-home .focus-row,.role-home .check-row{display:flex;justify-content:space-between;gap:10px;padding:13px 0;border-bottom:1px solid var(--line);font-size:13px;color:#617487}.role-home .focus-row b{color:var(--ink)}.role-home .check-row{justify-content:flex-start;align-items:center;color:#33475a}.role-home .check-row i{color:var(--accent);font-size:18px}.role-home .governance>div{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--line)}.role-home .governance b{font:800 12px 'Manrope';color:var(--accent)}.role-home .governance span{font-size:13px;font-weight:650;color:var(--ink)}
@media(max-width:900px){.role-home .metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.role-home .lower{grid-template-columns:1fr}}
@media(max-width:520px){.role-home .hero{padding:22px}.role-home .metrics{gap:8px}.role-home .metric{padding:13px}.role-home .metric-value{font-size:23px}}
</style>
<div class="role-home">
 <section class="hero mb-3"><div class="hero-kicker">DHYAS / MANAGER WORKSPACE</div><h1>Management Cockpit</h1><p>Pantau performa rental dan tindak lanjut yang membutuhkan keputusan manajerial.</p></section>
 <section class="metrics"><div class="metric"><div class="metric-icon"><i class="bi bi-calendar2-check"></i></div><div class="metric-label">Rental aktif</div><div class="metric-value">{{ number_format((float) ($rental ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-check-circle"></i></div><div class="metric-label">Rental selesai</div><div class="metric-value">{{ number_format((float) ($history ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-flag"></i></div><div class="metric-label">Kendala rental</div><div class="metric-value">{{ number_format((float) ($problem ?? 0), 0, ',', '.') }}</div></div>
<div class="metric"><div class="metric-icon"><i class="bi bi-people"></i></div><div class="metric-label">Pelanggan</div><div class="metric-value">{{ number_format((float) ($customer ?? 0), 0, ',', '.') }}</div></div></section>
 <section class="lower">
  <div class="panel"><h2>Management focus</h2><div class="panel-sub">Prioritas evaluasi berdasarkan indikator operasional.</div><div class="focus-row"><span>Kelancaran rental</span><b>{{ number_format((float)($rental ?? 0),0,',','.') }} aktif</b></div><div class="focus-row"><span>Kasus yang perlu ditinjau</span><b>{{ number_format((float)($problem ?? 0),0,',','.') }} kasus</b></div><div class="focus-row"><span>Riwayat terselesaikan</span><b>{{ number_format((float)($history ?? 0),0,',','.') }} transaksi</b></div></div>
  <div class="panel"><h2>Management workspace</h2><div class="panel-sub">Akses langsung ke area kerja sesuai peran Anda.</div>@if(\Illuminate\Support\Facades\Route::has('manager.rental.index'))<a class="action-link" href="{{ route('manager.rental.index') }}"><i class="bi bi-calendar-week"></i><span>Monitoring rental</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.rental.report'))<a class="action-link" href="{{ route('manager.rental.report') }}"><i class="bi bi-graph-up-arrow"></i><span>Laporan performa</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.pembayaran.index'))<a class="action-link" href="{{ route('manager.pembayaran.index') }}"><i class="bi bi-wallet2"></i><span>Pembayaran</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('manager.customer.index'))<a class="action-link" href="{{ route('manager.customer.index') }}"><i class="bi bi-person-lines-fill"></i><span>Pelanggan</span><i class="bi bi-arrow-up-right ms-auto"></i></a>@endif</div>
 </section>
</div>
@endsection
