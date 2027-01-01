@php
    $categoryRows = $itemsByCategory ?? collect();
    $maxCategory = max(1, (int) $categoryRows->max('total'));
    $rentalRows = $rentals ?? collect();
    $attentionCount = (int) ($dashboardAttentionCount ?? 0);
    $totalUnits = (int) ($dashboardTotalItems ?? 0);
    $availableUnits = (int) ($dashboardAvailableItems ?? 0);
    $rentedOrUnavailable = max(0, $totalUnits - $availableUnits);
    $availabilityPercent = $totalUnits > 0 ? (int) round(($availableUnits / $totalUnits) * 100) : 0;
@endphp
<style>
.dhyas-overview{--dh-navy:#0e2a43;--dh-blue:#155078;--dh-sky:#59aafe;--dh-cyan:#45d7e8;--dh-pink:#c22b78;--dh-line:rgba(191,224,255,.2);--dh-muted:#c1d9ec;color:#f4f9ff;font-family:'DM Sans',sans-serif;background:radial-gradient(ellipse at 78% 8%,rgba(116,34,196,.72),transparent 38%),radial-gradient(ellipse at 8% 95%,rgba(197,28,112,.72),transparent 38%),linear-gradient(125deg,#0e2a43 0%,#155078 48%,#1748a0 100%);border:1px solid rgba(159,211,255,.25);border-radius:20px;padding:clamp(14px,2vw,22px);min-width:0;overflow:hidden;box-shadow:0 18px 48px rgba(4,19,40,.22)}
.dhyas-overview *{box-sizing:border-box}
.dhyas-overview .dh-top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:0 0 16px;padding:15px 17px;border:1px solid var(--dh-line);border-radius:16px;background:linear-gradient(105deg,rgba(26,126,157,.55),rgba(103,34,196,.75));box-shadow:inset 0 1px rgba(255,255,255,.1)}
.dhyas-overview .dh-kicker{font-size:9px;font-weight:800;letter-spacing:.16em;color:#9eeaff;text-transform:uppercase}
.dhyas-overview h1{font:800 clamp(21px,2.3vw,29px)/1.2 Manrope,'DM Sans',sans-serif;color:#fff;margin:5px 0}
.dhyas-overview .dh-subtitle{font-size:11px;line-height:1.55;color:#d5eafa;margin:0}
.dhyas-overview .dh-date{display:flex;align-items:center;gap:8px;white-space:nowrap;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:11px;padding:9px 12px;color:#e8f6ff;font-size:10px}
.dhyas-overview .dh-date i{color:#73e8f5;font-size:14px}
.dhyas-overview .dh-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:14px}
.dhyas-overview .dh-stat{min-width:0;position:relative;overflow:hidden;background:linear-gradient(145deg,rgba(18,91,125,.82),rgba(28,48,111,.88));border:1px solid rgba(190,224,255,.22);border-radius:16px;padding:15px;box-shadow:inset 0 1px rgba(255,255,255,.08)}
.dhyas-overview .dh-stat:nth-child(2){background:linear-gradient(145deg,rgba(39,74,132,.88),rgba(66,34,131,.9))}
.dhyas-overview .dh-stat:nth-child(3){background:linear-gradient(145deg,rgba(77,42,157,.9),rgba(103,35,195,.9))}
.dhyas-overview .dh-stat:nth-child(4){background:linear-gradient(145deg,rgba(115,34,184,.9),rgba(84,36,169,.92))}
.dhyas-overview .dh-stat-head{display:flex;align-items:center;justify-content:space-between;gap:8px;color:#d5eaff;font-size:10px}
.dhyas-overview .dh-stat-icon{display:grid;place-items:center;width:32px;height:32px;flex:0 0 32px;border-radius:10px;background:rgba(112,230,244,.16);color:#79e9f3;font-size:16px}
.dhyas-overview .dh-stat-value{display:block;margin:9px 0 2px;font:800 clamp(22px,2.1vw,29px) Manrope,sans-serif;color:#fff;overflow-wrap:anywhere}
.dhyas-overview .dh-stat-label{font-size:10px;color:#d8eaff}
.dhyas-overview .dh-stat-note{font-size:9px;color:#a8d6ed;margin-top:5px}
.dhyas-overview .dh-main-grid{display:grid;grid-template-columns:minmax(0,1.45fr) minmax(260px,.9fr);gap:13px;margin-bottom:13px}
.dhyas-overview .dh-panel{background:linear-gradient(145deg,rgba(17,65,111,.78),rgba(40,38,123,.82));border:1px solid rgba(190,224,255,.22);border-radius:16px;padding:16px;min-width:0;box-shadow:inset 0 1px rgba(255,255,255,.07)}
.dhyas-overview .dh-panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:13px}
.dhyas-overview .dh-panel-title{font:800 13px Manrope,sans-serif;color:#fff;margin:0}
.dhyas-overview .dh-panel-desc{font-size:9px;color:#b9d5ea;margin:5px 0 0;line-height:1.5}
.dhyas-overview .dh-tag{font-size:8px;font-weight:800;letter-spacing:.06em;border-radius:20px;padding:5px 8px;background:rgba(78,210,235,.15);color:#9beefa;white-space:nowrap}
.dhyas-overview .dh-chart-row{display:grid;grid-template-columns:minmax(85px,120px) minmax(50px,1fr) 28px;gap:9px;align-items:center;margin:13px 0;font-size:9px;color:#d3e7f7}
.dhyas-overview .dh-track{height:8px;border-radius:20px;background:rgba(225,242,255,.14);overflow:hidden}
.dhyas-overview .dh-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#36d2df,#65baff,#9b79ff);box-shadow:0 0 12px rgba(89,170,254,.35)}
.dhyas-overview .dh-chart-row b{text-align:right;color:#fff;font-size:9px}
.dhyas-overview .dh-attention-item{display:flex;align-items:center;gap:9px;padding:10px 0;border-bottom:1px solid rgba(220,240,255,.13)}
.dhyas-overview .dh-attention-item:last-child{border-bottom:0;padding-bottom:0}
.dhyas-overview .dh-attention-icon{width:30px;height:30px;flex:0 0 30px;display:grid;place-items:center;border-radius:9px;background:rgba(255,198,91,.16);color:#ffd36e}
.dhyas-overview .dh-attention-copy{min-width:0;flex:1}
.dhyas-overview .dh-attention-copy strong{display:block;font-size:10px;color:#fff;line-height:1.4}
.dhyas-overview .dh-attention-copy small{display:block;color:#b5d2e8;font-size:8px;margin-top:3px}
.dhyas-overview .dh-attention-count{font-size:9px;font-weight:800;border-radius:20px;padding:5px 7px;background:rgba(255,191,89,.16);color:#ffdc8e;white-space:nowrap}
.dhyas-overview .dh-bottom-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:13px}
.dhyas-overview .dh-summary-line{display:flex;justify-content:space-between;gap:10px;padding:10px 0;border-bottom:1px solid rgba(220,240,255,.13);font-size:9px;color:#c1d9ec}
.dhyas-overview .dh-summary-line:last-child{border-bottom:0}
.dhyas-overview .dh-summary-line strong{color:#fff;font-size:10px;text-align:right}
.dhyas-overview .dh-action{display:flex;align-items:center;gap:9px;text-decoration:none;color:#e2f2ff;padding:8px 0;border-bottom:1px solid rgba(220,240,255,.13);font-size:9px;font-weight:700}
.dhyas-overview .dh-action:last-child{border-bottom:0}
.dhyas-overview .dh-action i:first-child{width:27px;height:27px;display:grid;place-items:center;border-radius:8px;background:rgba(73,211,230,.16);color:#80e7f2;font-size:13px}
.dhyas-overview .dh-action i:last-child{margin-left:auto;color:#a7c9e3}
.dhyas-overview .dh-table-wrap{overflow-x:auto}
.dhyas-overview table{width:100%;border-collapse:collapse;min-width:500px;font-size:9px}
.dhyas-overview th{text-align:left;color:#a9cce4;font-size:8px;text-transform:uppercase;letter-spacing:.07em;padding:9px 7px;border-bottom:1px solid rgba(220,240,255,.2)}
.dhyas-overview td{padding:10px 7px;border-bottom:1px solid rgba(220,240,255,.12);color:#e1effb}
.dhyas-overview .dh-status{display:inline-block;padding:4px 8px;border-radius:20px;background:rgba(65,218,225,.16);color:#9cf4f1;font-size:8px;font-weight:800}
.dhyas-overview .dh-empty{padding:16px 8px;text-align:center;color:#bad3e7;font-size:9px}
.dhyas-overview .dh-unit-ring{width:94px;height:94px;border-radius:50%;margin:5px auto 12px;display:grid;place-items:center;background:conic-gradient(#39d5e6 0 {{ $availabilityPercent }}%,#32c89a {{ $availabilityPercent }}% 100%);position:relative}
.dhyas-overview .dh-unit-ring:before{content:"";position:absolute;inset:13px;border-radius:50%;background:#263b91}
.dhyas-overview .dh-unit-ring span{position:relative;font:800 17px Manrope,sans-serif;color:#fff}
.dhyas-overview .dh-legend{display:flex;justify-content:space-between;gap:8px;font-size:9px;color:#d5e8f7;padding:4px 0}
.dhyas-overview .dh-dot{display:inline-block;width:7px;height:7px;border-radius:50%;margin-right:6px;background:#39d5e6}
.dhyas-overview .dh-dot.alt{background:#32c89a}
@media(max-width:1050px){.dhyas-overview .dh-bottom-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:850px){.dhyas-overview .dh-main-grid{grid-template-columns:1fr}.dhyas-overview .dh-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.dhyas-overview{padding:10px;border-radius:14px}.dhyas-overview .dh-top{align-items:flex-start;flex-direction:column;margin-bottom:11px;padding:13px}.dhyas-overview .dh-date{white-space:normal}.dhyas-overview .dh-stats{gap:8px}.dhyas-overview .dh-stat{padding:11px}.dhyas-overview .dh-stat-value{font-size:21px}.dhyas-overview .dh-bottom-grid{grid-template-columns:1fr}.dhyas-overview .dh-panel{padding:13px}.dhyas-overview .dh-chart-row{grid-template-columns:80px minmax(40px,1fr) 24px;gap:7px}}

/* Match the reference's integrated navigation shell only while a Dhyas dashboard is visible. */
.wrapper:has(.dhyas-overview) .sidebar-wrapper{background:linear-gradient(180deg,#087b91 0%,#124d72 42%,#7d155f 100%)!important;box-shadow:8px 0 30px rgba(4,18,38,.18)}
.wrapper:has(.dhyas-overview) .sidebar-wrapper .sidebar-header{background:rgba(3,36,62,.2);border-bottom:1px solid rgba(220,245,255,.18)}
.wrapper:has(.dhyas-overview) .sidebar-wrapper .logo-text,.wrapper:has(.dhyas-overview) .sidebar-wrapper .menu-title,.wrapper:has(.dhyas-overview) .sidebar-wrapper .parent-icon{color:#f2f9ff!important}
.wrapper:has(.dhyas-overview) .sidebar-wrapper .metismenu a{color:#e0f3ff!important;border-radius:10px;margin:2px 10px;padding-left:12px}
.wrapper:has(.dhyas-overview) .sidebar-wrapper .metismenu a:hover,.wrapper:has(.dhyas-overview) .sidebar-wrapper .metismenu li.mm-active>a{background:rgba(124,218,255,.2)!important;color:#fff!important}
.wrapper:has(.dhyas-overview) .sidebar-wrapper .menu-label{color:#b6e5f3!important}
.wrapper:has(.dhyas-overview) header .navbar{background:linear-gradient(105deg,#087b91 0%,#253c8d 55%,#7022b6 100%)!important;border-bottom:1px solid rgba(200,230,255,.2)}
.wrapper:has(.dhyas-overview) .page-wrapper{background:#0e2a43}
.wrapper:has(.dhyas-overview) .page-content{background:transparent}

/* Dhyas: bright technical operations workspace with sky-blue surfaces and navy navigation. */
.dhyas-overview{--dh-line:#d8eafa;--dh-muted:#58738c;color:#12334d;background:linear-gradient(145deg,#f4faff 0%,#e8f4fc 100%);border:1px solid #d8eafa;box-shadow:0 16px 42px rgba(14,42,67,.09)}
.dhyas-overview .dh-top{background:linear-gradient(110deg,#0e2a43 0%,#155078 72%,#247eaa 100%);border:0;box-shadow:0 10px 25px rgba(14,42,67,.16)}
.dhyas-overview .dh-panel{background:#fff;border:1px solid #dcebf6;box-shadow:0 8px 22px rgba(14,42,67,.045)}
.dhyas-overview .dh-panel-title,.dhyas-overview .dh-stat-value,.dhyas-overview .dh-summary-line strong{color:#12334d}
.dhyas-overview .dh-panel-desc,.dhyas-overview .dh-chart-row,.dhyas-overview .dh-summary-line{color:#617b91}
.dhyas-overview .dh-stat{background:linear-gradient(145deg,#fff,#eef8ff);border:1px solid #d8eafa;box-shadow:0 7px 18px rgba(14,42,67,.04)}
.dhyas-overview .dh-stat:nth-child(2){background:linear-gradient(145deg,#fff,#edf7ff)}
.dhyas-overview .dh-stat:nth-child(3){background:linear-gradient(145deg,#fff,#eaf8fb)}
.dhyas-overview .dh-stat:nth-child(4){background:linear-gradient(145deg,#fff,#f0f5ff)}
.dhyas-overview .dh-stat-head,.dhyas-overview .dh-stat-label{color:#45647d}
.dhyas-overview .dh-stat-note{color:#7893a8}
.dhyas-overview .dh-stat-icon{background:#e5f5ff;color:#1687bd}
.dhyas-overview .dh-tag{background:#e7f6fc;color:#147da8}
.dhyas-overview .dh-track{background:#e8f1f7}.dhyas-overview .dh-fill{background:linear-gradient(90deg,#59aafe,#25c4d8);box-shadow:none}
.dhyas-overview .dh-attention-item{border-color:#e7eff5}.dhyas-overview .dh-attention-icon{background:#fff4dc;color:#bd8120}
.dhyas-overview .dh-attention-copy strong{color:#173c58}.dhyas-overview .dh-attention-copy small{color:#7890a3}
.dhyas-overview .dh-attention-count{background:#fff3d9;color:#9a6818}
.dhyas-overview .dh-action{color:#17405d;border-color:#e7eff5}.dhyas-overview .dh-action i:first-child{background:#e6f6ff;color:#1687bd}.dhyas-overview .dh-action i:last-child{color:#8ba7ba}
.dhyas-overview .dh-summary-line{border-color:#e7eff5}
.dhyas-overview th{color:#6b879c;border-color:#e1edf5}.dhyas-overview td{color:#23445d;border-color:#edf3f7}.dhyas-overview .dh-status{background:#e5f7f7;color:#148b91}
.dhyas-overview .dh-empty{color:#7890a3}.dhyas-overview .dh-unit-ring:before{background:#fff}.dhyas-overview .dh-unit-ring span{color:#12334d}
.dhyas-overview .dh-legend{color:#617b91}.dhyas-overview .dh-dot{background:#59aafe}.dhyas-overview .dh-dot.alt{background:#25c4a5}
.wrapper:has(.dhyas-overview) .sidebar-wrapper{background:linear-gradient(180deg,#0e2a43 0%,#155078 58%,#1a7798 100%)!important}
.wrapper:has(.dhyas-overview) header .navbar{background:linear-gradient(100deg,#0e2a43,#155078 70%,#247eaa)!important}
.wrapper:has(.dhyas-overview) .page-wrapper{background:#edf5fb}

</style>
<div class="dhyas-overview">
    <header class="dh-top">
        <div>
            <div class="dh-kicker">DHYAS / {{ $dashboardRoleLabel }}</div>
            <h1>{{ $dashboardTitle }}</h1>
            <p class="dh-subtitle">{{ $dashboardSubtitle }}</p>
        </div>
        <div class="dh-date"><i class="bi bi-calendar3"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
    </header>

    <section class="dh-stats">
        @foreach($dashboardMetrics as $metric)
            <article class="dh-stat">
                <div class="dh-stat-head"><span>{{ $metric['label'] }}</span><span class="dh-stat-icon"><i class="bi {{ $metric['icon'] }}"></i></span></div>
                <strong class="dh-stat-value">{{ number_format((int) $metric['value'], 0, ',', '.') }}</strong>
                <div class="dh-stat-label">{{ $metric['eyebrow'] ?? 'RINGKASAN' }}</div>
                <div class="dh-stat-note">{{ $metric['note'] ?? 'Ringkasan data operasional' }}</div>
            </article>
        @endforeach
    </section>

    <div class="dh-main-grid">
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Komposisi inventaris</h2><p class="dh-panel-desc">Jumlah unit pada setiap kategori inventaris.</p></div><span class="dh-tag">INVENTARIS</span></div>
            @forelse($categoryRows as $categoryRow)
                <div class="dh-chart-row">
                    <span>{{ \Illuminate\Support\Str::limit(optional($categoryRow->cat)->name ?? 'Tanpa kategori', 18) }}</span>
                    <div class="dh-track"><div class="dh-fill" style="width:{{ min(100, ((int) $categoryRow->total / $maxCategory) * 100) }}%"></div></div>
                    <b>{{ number_format((int) $categoryRow->total, 0, ',', '.') }}</b>
                </div>
            @empty
                <div class="dh-empty">Belum ada data kategori inventaris.</div>
            @endforelse
        </section>

        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Status ketersediaan unit</h2><p class="dh-panel-desc">Perbandingan unit tersedia dan tidak tersedia.</p></div><span class="dh-tag">KONDISI ASET</span></div>
            <div class="dh-unit-ring"><span>{{ $availabilityPercent }}%</span></div>
            <div class="dh-legend"><span><i class="dh-dot"></i>Tersedia</span><strong>{{ number_format($availableUnits,0,',','.') }}</strong></div>
            <div class="dh-legend"><span><i class="dh-dot alt"></i>Digunakan / lainnya</span><strong>{{ number_format($rentedOrUnavailable,0,',','.') }}</strong></div>
        </section>
    </div>

    <div class="dh-bottom-grid">
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Perlu perhatian</h2><p class="dh-panel-desc">Prioritas operasional yang perlu dipantau.</p></div><span class="dh-tag">MONITORING</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-calendar2-week"></i></span><div class="dh-attention-copy"><strong>{{ $dashboardDueLabel }}</strong><small>Jadwal pengembalian dalam periode pemantauan</small></div><span class="dh-attention-count">{{ $attentionCount }}</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-exclamation-triangle"></i></span><div class="dh-attention-copy"><strong>{{ $dashboardIssueLabel }}</strong><small>Rental perlu tindak lanjut</small></div><span class="dh-attention-count">{{ (int) ($dashboardIssueCount ?? 0) }}</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-tools"></i></span><div class="dh-attention-copy"><strong>Unit dalam perawatan</strong><small>Unit yang sedang tidak siap digunakan</small></div><span class="dh-attention-count">{{ (int) ($dashboardMaintenanceCount ?? 0) }}</span></div>
        </section>
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Akses cepat</h2><p class="dh-panel-desc">Modul sesuai hak akses Anda.</p></div></div>
            @foreach($dashboardActions as $action)
                @if(\Illuminate\Support\Facades\Route::has($action['route']))
                    <a class="dh-action" href="{{ route($action['route']) }}"><i class="bi {{ $action['icon'] }}"></i><span>{{ $action['label'] }}</span><i class="bi bi-chevron-right"></i></a>
                @endif
            @endforeach
        </section>
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Ringkasan rental</h2><p class="dh-panel-desc">Status aktivitas rental saat ini.</p></div></div>
            <div class="dh-summary-line"><span>Rental aktif</span><strong>{{ number_format((int) ($dashboardActiveRentals ?? 0),0,',','.') }}</strong></div>
            <div class="dh-summary-line"><span>Rental selesai</span><strong>{{ number_format((int) ($dashboardCompletedRentals ?? 0),0,',','.') }}</strong></div>
            <div class="dh-summary-line"><span>Total pelanggan</span><strong>{{ number_format((int) ($dashboardCustomers ?? 0),0,',','.') }}</strong></div>
        </section>
    </div>

    @if($rentalRows->isNotEmpty())
    <section class="dh-panel" style="margin-top:13px">
        <div class="dh-panel-head"><div><h2 class="dh-panel-title">Penyewaan terbaru</h2><p class="dh-panel-desc">Daftar rental aktif yang perlu dipantau.</p></div><span class="dh-tag">{{ $rentalRows->count() }} DATA</span></div>
        <div class="dh-table-wrap"><table><thead><tr><th>Pelanggan / Perusahaan</th><th>No. PO</th><th>Accessories</th><th>Tanggal kembali</th><th>Status</th></tr></thead><tbody>
        @foreach($rentalRows as $rentalRow)
            <tr><td><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong></td><td>{{ $rentalRow->no_po ?? '-' }}</td><td>{{ \Illuminate\Support\Str::limit($rentalRow->access ?? '-', 32) }}</td><td>{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M Y') : '-' }}</td><td><span class="dh-status">Aktif</span></td></tr>
        @endforeach
        </tbody></table></div>
    </section>
    @endif
</div>
