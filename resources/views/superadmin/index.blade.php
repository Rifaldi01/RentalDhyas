@extends('layouts.app')
@section('content')
@php
    $metricA = (int) ($rental ?? 0);
    $metricB = (int) ($history ?? 0);
    $metricC = (int) ($problem ?? 0);
    $metricD = (int) ($customer ?? 0);
    $categoryRows = $itemsByCategory ?? collect();
    $maxCategory = max(1, (int) $categoryRows->max('total'));
    $rentalRows = $rentals ?? collect();
    $rentalCount = $rentalRows->count();
@endphp

<style>
.dashx{--ink:#0e2a43;--accent:#59aafe;--soft:#eaf5ff;--line:#e2edf5;color:#18344b;font-family:'DM Sans',sans-serif}
.dashx .mast{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;padding:8px 2px 22px}.dashx .eyebrow{font-size:10px;font-weight:800;letter-spacing:.2em;color:#59aafe}.dashx h1{font:800 clamp(25px,3vw,36px) Manrope,sans-serif;color:var(--ink);margin:7px 0}.dashx .sub{color:#74899b;font-size:13px;max-width:650px}.dashx .stamp{background:#fff;border:1px solid var(--line);padding:10px 14px;border-radius:12px;color:#527087;font-size:12px;white-space:nowrap}
.dashx .hero{background:linear-gradient(115deg,#0e2a43,#164c70 68%,#59aafe);border-radius:22px;color:white;padding:25px 28px;display:flex;align-items:center;justify-content:space-between;gap:18px;overflow:hidden;position:relative}.dashx .hero:after{content:"";position:absolute;width:260px;height:260px;border:1px solid #ffffff35;border-radius:50%;right:4%;top:-180px;box-shadow:0 0 0 32px #ffffff0c,0 0 0 66px #ffffff0a}.dashx .hero small{letter-spacing:.2em;color:#b9e1ff;font-weight:800}.dashx .hero strong{display:block;font:800 22px Manrope;margin:8px 0}.dashx .hero p{margin:0;color:#d7eaff;font-size:13px}.dashx .hero-icon{font-size:48px;color:#ffffffb5;z-index:1}
.dashx .metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin:16px 0}.dashx .metric{background:#fff;border:1px solid var(--line);border-radius:16px;padding:17px;box-shadow:0 7px 20px #0e2a4308;transition:.2s}.dashx .metric:hover{transform:translateY(-3px);box-shadow:0 14px 26px #0e2a4315}.dashx .metric-top{display:flex;justify-content:space-between;align-items:center}.dashx .metric-icon{width:38px;height:38px;border-radius:12px;background:var(--soft);color:#17649d;display:grid;place-items:center;font-size:18px}.dashx .metric small{color:#7c90a2;font-size:11px}.dashx .metric b{display:block;font:800 29px Manrope;color:var(--ink);margin:12px 0 3px}.dashx .metric span{font-size:11px;color:#8294a3}
.dashx .grid{display:grid;grid-template-columns:1.15fr .85fr;gap:15px}.dashx .panel{background:#fff;border:1px solid var(--line);border-radius:17px;padding:20px;min-width:0}.dashx .panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:17px}.dashx .panel h2{font:800 15px Manrope;color:var(--ink);margin:0}.dashx .panel p{font-size:11px;color:#8a9bab;margin:5px 0 0}.dashx .chart-row{display:grid;grid-template-columns:110px 1fr 34px;gap:10px;align-items:center;margin:13px 0;font-size:12px;color:#61788b}.dashx .track{height:10px;background:#edf4f9;border-radius:20px;overflow:hidden}.dashx .fill{height:100%;background:linear-gradient(90deg,#0e2a43,#59aafe);border-radius:20px;transition:width .35s}.dashx .chart-row button{border:0;background:none;padding:0;text-align:left;color:inherit}.dashx .chart-row button:hover,.dashx .chart-row button.selected{color:#17649d;font-weight:800;text-decoration:underline;text-underline-offset:4px}.dashx .chart-row b{text-align:right;color:var(--ink)}
.dashx .action{display:flex;align-items:center;gap:12px;text-decoration:none;color:#294b65;border:1px solid #eaf1f7;border-radius:12px;padding:12px;margin:9px 0;transition:.2s}.dashx .action:hover{border-color:#8cc8ff;background:#f5fbff;transform:translateX(3px)}.dashx .action i:first-child{width:34px;height:34px;display:grid;place-items:center;background:#edf7ff;color:#328fe8;border-radius:10px;font-size:17px}.dashx .action span{font-size:12px;font-weight:700}.dashx .action i:last-child{margin-left:auto;color:#8aa0b1}
.dashx .table-tools{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.dashx .search{border:1px solid var(--line);border-radius:10px;padding:8px 11px;font:12px 'DM Sans';outline:none;min-width:190px}.dashx .search:focus{border-color:#59aafe;box-shadow:0 0 0 3px #59aafe20}.dashx table{width:100%;border-collapse:collapse;font-size:12px}.dashx th{text-align:left;color:#8a9bab;font-size:10px;text-transform:uppercase;letter-spacing:.08em;padding:11px 8px;border-bottom:1px solid var(--line)}.dashx td{padding:12px 8px;border-bottom:1px solid #eff4f8;color:#4d667a}.dashx .pill{background:#eaf6ff;color:#17649d;border-radius:20px;padding:5px 9px;font-size:10px;font-weight:800}.dashx .empty{padding:24px;text-align:center;color:#91a1af;font-size:12px}
@media(max-width:900px){.dashx .metrics{grid-template-columns:repeat(2,1fr)}.dashx .grid{grid-template-columns:1fr}.dashx .mast{align-items:flex-start;flex-direction:column}}@media(max-width:520px){.dashx .metrics{gap:8px}.dashx .metric{padding:12px}.dashx .metric b{font-size:23px}.dashx .hero{padding:20px}.dashx .stamp{white-space:normal}}

/* Dashboard refresh: Dhyas identity */
.dashx{--ink:#0e2a43;--accent:#59aafe;--soft:#edf6fc;--line:#e2edf5;background:#f6f9fc;padding:18px;border-radius:18px}
.dashx .hero{display:none}
.dashx .mast{align-items:center;padding:4px 2px 18px}
.dashx .eyebrow{color:#328fe8}
.dashx h1{font-size:clamp(24px,2.6vw,32px);font-weight:800;color:#0e2a43}
.dashx .stamp{border-radius:12px;box-shadow:0 3px 14px #0e2a4308}
.dashx .metrics{gap:14px;margin:0 0 16px}
.dashx .metric{border-radius:16px;padding:18px;box-shadow:0 4px 18px #0e2a4308}
.dashx .metric-icon{background:#edf6fc;color:#17649d}
.dashx .metric b,.dashx .metric-value{color:#0e2a43}
.dashx .grid{grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr);gap:14px}
.dashx .panel{border-radius:16px;padding:19px;box-shadow:0 4px 18px #0e2a4308}
.dashx .panel h2{color:#0e2a43}
.dashx .fill{background:linear-gradient(125deg,#0e2a43 0%,#155078 48%,#59aafe 100%)}
.dashx .action{border-radius:11px}
.dashx .action i:first-child{background:#edf6fc;color:#17649d}
.dashx .pill{background:#edf6fc;color:#17649d}
.dashx .search{border-radius:10px;padding:9px 11px}
@media(max-width:900px){.dashx .grid{grid-template-columns:1fr}}

</style>
<div class="dashx">
<header class="mast"><div><div class="eyebrow">BUSINESS INTELLIGENCE / OVERVIEW</div><h1>Operations Command Center</h1><div class="sub">Satu tampilan menyeluruh untuk mengawasi aktivitas rental, aset, pelanggan, dan tata kelola sistem.</div></div><div class="stamp"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l, d F Y') }}</div></header>
<section class="hero"><div><small>DHYAS / SUPER ADMIN WORKSPACE</small><strong>Operations Command Center</strong><p>Satu tampilan menyeluruh untuk mengawasi aktivitas rental, aset, pelanggan, dan tata kelola sistem.</p></div><i class="bi bi-speedometer2 hero-icon"></i></section>
<section class="metrics"><article class="metric"><div class="metric-top"><span class="metric-icon"><i class="bi bi-calendar2-check"></i></span><small>INDICATOR 01</small></div><div class="metric-label">Rental aktif</div><div class="metric-value">{{ number_format($metricA, 0, ',', '.') }}</div><div class="">Posisi operasional saat ini</div></article><article class="metric"><div class="metric-top"><span class="metric-icon"><i class="bi bi-check2-circle"></i></span><small>INDICATOR 02</small></div><div class="metric-label">Rental selesai</div><div class="metric-value">{{ number_format($metricB, 0, ',', '.') }}</div><div class="">Akumulasi data tercatat</div></article><article class="metric"><div class="metric-top"><span class="metric-icon"><i class="bi bi-exclamation-triangle"></i></span><small>INDICATOR 03</small></div><div class="metric-label">Kendala terbuka</div><div class="metric-value">{{ number_format($metricC, 0, ',', '.') }}</div><div class="">Perlu pemantauan</div></article><article class="metric"><div class="metric-top"><span class="metric-icon"><i class="bi bi-people"></i></span><small>INDICATOR 04</small></div><div class="metric-label">Pelanggan</div><div class="metric-value">{{ number_format($metricD, 0, ',', '.') }}</div><div class="">Basis data aplikasi</div></article></section>
<div class="grid"><section class="panel"><div class="panel-head"><div><h2>Asset distribution</h2><p>Distribusi unit berdasarkan kategori yang tercatat.</p></div><span class="pill">LIVE DATA</span></div>
@if($categoryRows->isEmpty())<div class="empty">Belum ada data kategori inventaris.</div>@else
@foreach($categoryRows as $categoryRow)
<div class="chart-row"><button type="button" class="category-filter" data-category="{{ strtolower(optional($categoryRow->cat)->name ?? 'tanpa kategori') }}">{{ \Illuminate\Support\Str::limit(optional($categoryRow->cat)->name ?? 'Tanpa kategori', 17) }}</button><div class="track"><div class="fill" style="width:{{ min(100, ((int) $categoryRow->total / $maxCategory) * 100) }}%"></div></div><b>{{ number_format((int) $categoryRow->total, 0, ',', '.') }}</b></div>
@endforeach
@endif</section><section class="panel"><div class="panel-head"><div><h2>Quick actions</h2><p>Buka modul yang paling sering digunakan.</p></div></div>
@if(\Illuminate\Support\Facades\Route::has('superadmin.integrations.index'))<a class="action" href="{{ route('superadmin.integrations.index') }}"><i class="bi bi-diagram-3"></i><span>Integrasi aplikasi</span><i class="bi bi-arrow-up-right"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('superadmin.account.index'))<a class="action" href="{{ route('superadmin.account.index') }}"><i class="bi bi-people"></i><span>Manajemen pengguna</span><i class="bi bi-arrow-up-right"></i></a>@endif
@if(\Illuminate\Support\Facades\Route::has('superadmin.rental.index'))<a class="action" href="{{ route('superadmin.rental.index') }}"><i class="bi bi-clipboard-data"></i><span>Seluruh transaksi</span><i class="bi bi-arrow-up-right"></i></a>@endif
</section></div>
<section class="panel" style="margin-top:15px"><div class="tablebar"><div><h2 class="">Upcoming returns</h2><p>Daftar rental aktif yang mendekati tanggal akhir.</p></div><input class="search" id="rentalSearch" type="search" placeholder="Cari pelanggan / nomor PO..."></div>
<div style="overflow-x:auto"><table><thead><tr><th>Pelanggan / Perusahaan</th><th>No. PO</th><th>Accessories</th><th>Tanggal kembali</th><th>Status</th></tr></thead><tbody id="rentalRows">
@forelse($rentalRows as $rentalRow)
<tr data-search="{{ strtolower(($rentalRow->name_company ?? '').' '.($rentalRow->no_po ?? '').' '.($rentalRow->access ?? '')) }}"><td><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong></td><td>{{ $rentalRow->no_po ?? '-' }}</td><td>{{ \Illuminate\Support\Str::limit($rentalRow->access ?? '-', 35) }}</td><td>{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M Y') : '-' }}</td><td><span class="pill">Aktif</span></td></tr>
@empty<tr><td colspan="5" class="empty">Tidak ada rental yang mendekati tanggal pengembalian.</td></tr>@endforelse
</tbody></table></div><div class="panel-desc" style="margin:12px 0 0">Menampilkan {{ $rentalCount }} jadwal dari data rental aktif yang masuk rentang pemantauan.</div></section>
<div class="category-selection" aria-live="polite" style="font-size:11px;color:#8998a5;margin-top:10px">Pilih kategori pada grafik untuk menyorot fokus inventaris.</div>
</div>
<script>
(function(){
 const root=document.querySelector('.dashx'); if(!root)return;
 const search=root.querySelector('#rentalSearch');
 const rows=[...root.querySelectorAll('#rentalRows tr[data-search]')];
 search?.addEventListener('input',()=>{const q=search.value.toLowerCase().trim();rows.forEach(row=>row.hidden=!row.dataset.search.includes(q));});
 root.querySelectorAll('.category-filter').forEach(btn=>btn.addEventListener('click',()=>{
   root.querySelectorAll('.category-filter').forEach(x=>x.classList.remove('selected'));
   btn.classList.add('selected');
   const label=btn.dataset.category;
   const target=root.querySelector('.category-selection');
   if(target)target.textContent='Kategori dipilih: '+label;
 }));
 const clock=root.querySelector('[data-live-clock]');
 if(clock){const tick=()=>clock.textContent=new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'});tick();setInterval(tick,1000);}
})();
</script>
@endsection
