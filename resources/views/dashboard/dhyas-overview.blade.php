@php
    $categoryRows = $itemsByCategory ?? collect();
    $maxCategory = max(1, (int) $categoryRows->max('total'));
    $rentalRows = $rentals ?? collect();
    $attentionCount = (int) ($dashboardAttentionCount ?? 0);
@endphp
<style>
.dhyas-overview{--dh-ink:#0e2a43;--dh-blue:#155078;--dh-accent:#59aafe;--dh-soft:#edf6fc;--dh-line:#e5edf4;--dh-muted:#7e91a2;color:var(--dh-ink);font-family:'DM Sans',sans-serif;background:#f5f8fb;border:1px solid #edf1f5;border-radius:20px;padding:clamp(14px,2vw,24px);min-width:0}
.dhyas-overview *{box-sizing:border-box}
.dhyas-overview .dh-top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:0 0 20px}
.dhyas-overview .dh-kicker{font-size:10px;font-weight:800;letter-spacing:.16em;color:#328fe8;text-transform:uppercase}
.dhyas-overview h1{font:800 clamp(23px,2.4vw,31px)/1.2 Manrope,'DM Sans',sans-serif;color:var(--dh-ink);margin:6px 0}
.dhyas-overview .dh-subtitle{font-size:12px;line-height:1.6;color:var(--dh-muted);margin:0}
.dhyas-overview .dh-date{display:flex;align-items:center;gap:9px;white-space:nowrap;background:#fff;border:1px solid var(--dh-line);border-radius:12px;padding:10px 13px;color:#526d82;font-size:11px}
.dhyas-overview .dh-date i{color:#328fe8;font-size:15px}
.dhyas-overview .dh-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:15px}
.dhyas-overview .dh-stat{min-width:0;background:#fff;border:1px solid var(--dh-line);border-radius:16px;padding:16px;box-shadow:0 4px 16px #0e2a4307}
.dhyas-overview .dh-stat-head{display:flex;align-items:center;justify-content:space-between;gap:8px;color:var(--dh-muted);font-size:10px}
.dhyas-overview .dh-stat-icon{display:grid;place-items:center;width:35px;height:35px;flex:0 0 35px;border-radius:11px;background:var(--dh-soft);color:#17649d;font-size:17px}
.dhyas-overview .dh-stat-value{display:block;margin:12px 0 3px;font:800 clamp(23px,2.2vw,29px) Manrope,sans-serif;color:var(--dh-ink);overflow-wrap:anywhere}
.dhyas-overview .dh-stat-label{font-size:11px;color:#6f8293}
.dhyas-overview .dh-stat-note{font-size:10px;color:#9aa8b4;margin-top:5px}
.dhyas-overview .dh-main-grid{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(270px,.9fr);gap:14px;margin-bottom:14px}
.dhyas-overview .dh-panel{background:#fff;border:1px solid var(--dh-line);border-radius:16px;padding:17px;min-width:0;box-shadow:0 4px 16px #0e2a4306}
.dhyas-overview .dh-panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:15px}
.dhyas-overview .dh-panel-title{font:800 14px Manrope,sans-serif;color:var(--dh-ink);margin:0}
.dhyas-overview .dh-panel-desc{font-size:10px;color:#91a0ad;margin:5px 0 0;line-height:1.5}
.dhyas-overview .dh-tag{font-size:9px;font-weight:800;letter-spacing:.06em;border-radius:20px;padding:5px 8px;background:var(--dh-soft);color:#17649d;white-space:nowrap}
.dhyas-overview .dh-chart-row{display:grid;grid-template-columns:minmax(85px,120px) minmax(50px,1fr) 30px;gap:10px;align-items:center;margin:14px 0;font-size:10px;color:#61788b}
.dhyas-overview .dh-track{height:9px;border-radius:20px;background:#edf3f7;overflow:hidden}
.dhyas-overview .dh-fill{height:100%;border-radius:20px;background:linear-gradient(125deg,#0e2a43 0%,#155078 48%,#59aafe 100%)}
.dhyas-overview .dh-chart-row b{text-align:right;color:var(--dh-ink);font-size:10px}
.dhyas-overview .dh-attention-item{display:flex;align-items:center;gap:10px;padding:11px 0;border-bottom:1px solid #f0f3f6}
.dhyas-overview .dh-attention-item:last-child{border-bottom:0;padding-bottom:0}
.dhyas-overview .dh-attention-icon{width:32px;height:32px;flex:0 0 32px;display:grid;place-items:center;border-radius:10px;background:#fff4e9;color:#d68a34}
.dhyas-overview .dh-attention-copy{min-width:0;flex:1}
.dhyas-overview .dh-attention-copy strong{display:block;font-size:11px;color:#334e63;line-height:1.4}
.dhyas-overview .dh-attention-copy small{display:block;color:#91a0ad;font-size:9px;margin-top:3px}
.dhyas-overview .dh-attention-count{font-size:9px;font-weight:800;border-radius:20px;padding:5px 7px;background:#fff4e9;color:#bd792c;white-space:nowrap}
.dhyas-overview .dh-bottom-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
.dhyas-overview .dh-summary-line{display:flex;justify-content:space-between;gap:10px;padding:11px 0;border-bottom:1px solid #f0f3f6;font-size:10px;color:#718597}
.dhyas-overview .dh-summary-line:last-child{border-bottom:0}
.dhyas-overview .dh-summary-line strong{color:var(--dh-ink);font-size:11px;text-align:right}
.dhyas-overview .dh-action{display:flex;align-items:center;gap:10px;text-decoration:none;color:#39576d;padding:9px 0;border-bottom:1px solid #f0f3f6;font-size:10px;font-weight:700}
.dhyas-overview .dh-action:last-child{border-bottom:0}
.dhyas-overview .dh-action i:first-child{width:29px;height:29px;display:grid;place-items:center;border-radius:9px;background:var(--dh-soft);color:#17649d;font-size:14px}
.dhyas-overview .dh-action i:last-child{margin-left:auto;color:#9aabba}
.dhyas-overview .dh-table-wrap{overflow-x:auto}
.dhyas-overview table{width:100%;border-collapse:collapse;min-width:520px;font-size:10px}
.dhyas-overview th{text-align:left;color:#8b9aa7;font-size:9px;text-transform:uppercase;letter-spacing:.07em;padding:10px 8px;border-bottom:1px solid var(--dh-line)}
.dhyas-overview td{padding:11px 8px;border-bottom:1px solid #f0f3f6;color:#536d81}
.dhyas-overview .dh-status{display:inline-block;padding:5px 8px;border-radius:20px;background:#edf6fc;color:#17649d;font-size:9px;font-weight:800}
.dhyas-overview .dh-empty{padding:18px 8px;text-align:center;color:#91a0ad;font-size:10px}
@media(max-width:1050px){.dhyas-overview .dh-bottom-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:850px){.dhyas-overview .dh-main-grid{grid-template-columns:1fr}.dhyas-overview .dh-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.dhyas-overview{padding:12px;border-radius:14px}.dhyas-overview .dh-top{align-items:flex-start;flex-direction:column;margin-bottom:14px}.dhyas-overview .dh-date{white-space:normal}.dhyas-overview .dh-stats{gap:8px}.dhyas-overview .dh-stat{padding:12px}.dhyas-overview .dh-stat-value{font-size:23px}.dhyas-overview .dh-bottom-grid{grid-template-columns:1fr}.dhyas-overview .dh-panel{padding:14px}}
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
                <div class="dh-stat-head"><span class="dh-stat-icon"><i class="bi {{ $metric['icon'] }}"></i></span><span>{{ $metric['eyebrow'] ?? 'RINGKASAN' }}</span></div>
                <strong class="dh-stat-value">{{ number_format((int) $metric['value'], 0, ',', '.') }}</strong>
                <div class="dh-stat-label">{{ $metric['label'] }}</div>
                <div class="dh-stat-note">{{ $metric['note'] ?? 'Data operasional aplikasi' }}</div>
            </article>
        @endforeach
    </section>

    <div class="dh-main-grid">
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Komposisi inventaris</h2><p class="dh-panel-desc">Jumlah unit pada setiap kategori inventaris.</p></div><span class="dh-tag">DATA INVENTARIS</span></div>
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
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Perlu perhatian</h2><p class="dh-panel-desc">Prioritas operasional yang perlu dipantau.</p></div><span class="dh-tag">MONITORING</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-calendar2-week"></i></span><div class="dh-attention-copy"><strong>{{ $dashboardDueLabel }}</strong><small>Jadwal pengembalian dalam rentang pemantauan</small></div><span class="dh-attention-count">{{ $attentionCount }}</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-exclamation-triangle"></i></span><div class="dh-attention-copy"><strong>{{ $dashboardIssueLabel }}</strong><small>Rental berstatus kendala / perlu tindak lanjut</small></div><span class="dh-attention-count">{{ (int) ($dashboardIssueCount ?? 0) }}</span></div>
            <div class="dh-attention-item"><span class="dh-attention-icon"><i class="bi bi-tools"></i></span><div class="dh-attention-copy"><strong>Unit dalam perawatan</strong><small>Unit yang sedang tidak siap digunakan</small></div><span class="dh-attention-count">{{ (int) ($dashboardMaintenanceCount ?? 0) }}</span></div>
        </section>
    </div>

    <div class="dh-bottom-grid">
        <section class="dh-panel">
            <div class="dh-panel-head"><div><h2 class="dh-panel-title">Kesiapan aset</h2><p class="dh-panel-desc">Ringkasan kondisi inventaris.</p></div></div>
            <div class="dh-summary-line"><span>Total unit terdata</span><strong>{{ number_format((int) ($dashboardTotalItems ?? 0),0,',','.') }}</strong></div>
            <div class="dh-summary-line"><span>Unit tersedia</span><strong>{{ number_format((int) ($dashboardAvailableItems ?? 0),0,',','.') }}</strong></div>
            <div class="dh-summary-line"><span>Unit perawatan</span><strong>{{ number_format((int) ($dashboardMaintenanceCount ?? 0),0,',','.') }}</strong></div>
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
    <section class="dh-panel" style="margin-top:14px">
        <div class="dh-panel-head"><div><h2 class="dh-panel-title">Jadwal pengembalian terdekat</h2><p class="dh-panel-desc">Rental aktif yang masuk periode pemantauan.</p></div><span class="dh-tag">{{ $rentalRows->count() }} JADWAL</span></div>
        <div class="dh-table-wrap"><table><thead><tr><th>Pelanggan / Perusahaan</th><th>No. PO</th><th>Accessories</th><th>Tanggal kembali</th><th>Status</th></tr></thead><tbody>
        @foreach($rentalRows as $rentalRow)
            <tr><td><strong>{{ $rentalRow->name_company ?? 'Pelanggan' }}</strong></td><td>{{ $rentalRow->no_po ?? '-' }}</td><td>{{ \Illuminate\Support\Str::limit($rentalRow->access ?? '-', 32) }}</td><td>{{ $rentalRow->date_end ? \Carbon\Carbon::parse($rentalRow->date_end)->translatedFormat('d M Y') : '-' }}</td><td><span class="dh-status">Aktif</span></td></tr>
        @endforeach
        </tbody></table></div>
    </section>
    @endif
</div>
