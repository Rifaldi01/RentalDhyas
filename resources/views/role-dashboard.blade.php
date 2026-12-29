@php
    $dashboardTheme = $dashboardTheme ?? 'dhyas';
    $dashboardStats = $dashboardStats ?? [];
    $dashboardShortcuts = $dashboardShortcuts ?? [];
    $categoryTotal = collect($itemsByCategory ?? [])->sum('total');
    $categoryAvailable = collect($itemsByCategory ?? [])->sum('available');
@endphp

<style>
    .rd-dashboard { --dash-primary:#0e2a43; --dash-accent:#59aafe; --dash-soft:rgba(89,170,254,.12); color:#203044; }
    .rd-dashboard.adhijasa { --dash-primary:#0b1b5e; --dash-accent:#950341; --dash-soft:rgba(149,3,65,.09); }
    .rd-dashboard .dash-hero { position:relative; overflow:hidden; border:0; border-radius:18px; color:#fff; padding:26px 28px; background:linear-gradient(115deg,var(--dash-primary) 0%, color-mix(in srgb,var(--dash-primary) 72%,var(--dash-accent)) 58%,var(--dash-accent) 120%); box-shadow:0 12px 30px rgba(15,35,60,.12); }
    .rd-dashboard .dash-hero:after { content:""; position:absolute; width:230px;height:230px;border:1px solid rgba(255,255,255,.16);border-radius:50%;right:-65px;top:-115px;box-shadow:0 0 0 28px rgba(255,255,255,.045),0 0 0 58px rgba(255,255,255,.035); }
    .rd-dashboard .dash-eyebrow { font-size:11px;letter-spacing:.16em;text-transform:uppercase;opacity:.76;font-weight:700; }
    .rd-dashboard .dash-hero h2 { color:#fff;font-weight:750;letter-spacing:-.03em;margin:7px 0 5px;font-size:clamp(22px,3vw,30px); }
    .rd-dashboard .dash-hero p { color:rgba(255,255,255,.82);margin:0;max-width:680px; }
    .rd-dashboard .dash-card { height:100%;border:1px solid #e9eef5;border-radius:15px;background:#fff;box-shadow:0 5px 18px rgba(20,40,70,.045);transition:transform .18s ease,box-shadow .18s ease; }
    .rd-dashboard .dash-card:hover { transform:translateY(-2px);box-shadow:0 10px 24px rgba(20,40,70,.08); }
    .rd-dashboard .dash-card .card-body { padding:19px; }
    .rd-dashboard .dash-label { color:#748195;font-size:12px;font-weight:650;margin-bottom:9px; }
    .rd-dashboard .dash-value { color:#172b43;font-size:29px;line-height:1.1;font-weight:750;letter-spacing:-.04em; }
    .rd-dashboard .dash-icon { width:42px;height:42px;border-radius:13px;display:flex;align-items:center;justify-content:center;color:var(--dash-primary);background:var(--dash-soft);font-size:19px; }
    .rd-dashboard .dash-section { color:#172b43;font-weight:750;font-size:16px;margin:0; }
    .rd-dashboard .dash-section-sub { color:#8490a1;font-size:12px;margin-top:4px; }
    .rd-dashboard .dash-panel { border:1px solid #e9eef5;border-radius:15px;background:#fff;box-shadow:0 5px 18px rgba(20,40,70,.035); }
    .rd-dashboard .dash-progress { height:8px;border-radius:20px;background:#edf2f7;overflow:hidden; }
    .rd-dashboard .dash-progress span { display:block;height:100%;border-radius:20px;background:linear-gradient(90deg,var(--dash-primary),var(--dash-accent)); }
    .rd-dashboard .dash-link { color:var(--dash-primary);font-size:12px;font-weight:700;text-decoration:none; }
    .rd-dashboard .dash-shortcut { display:flex;align-items:center;gap:12px;padding:13px;border:1px solid #edf1f6;border-radius:12px;color:#25364a;text-decoration:none;height:100%; }
    .rd-dashboard .dash-shortcut:hover { border-color:var(--dash-accent);background:var(--dash-soft);color:var(--dash-primary); }
    .rd-dashboard .dash-shortcut i { font-size:20px;color:var(--dash-accent); }
    .rd-dashboard .dash-shortcut small { display:block;color:#8591a1;font-size:11px;margin-top:2px; }
    @media(max-width:575px){.rd-dashboard .dash-hero{padding:22px 19px}.rd-dashboard .dash-card .card-body{padding:15px}.rd-dashboard .dash-value{font-size:25px}}
</style>

<div class="rd-dashboard {{ $dashboardTheme }}">
    <section class="dash-hero mb-4">
        <div class="dash-eyebrow">{{ $dashboardBrand ?? 'Rental Operations' }} · Dashboard</div>
        <h2>{{ $dashboardTitle ?? 'Ringkasan Operasional' }}</h2>
        <p>{{ $dashboardDescription ?? 'Pantau aktivitas dan informasi penting aplikasi dalam satu tampilan.' }}</p>
    </section>

    <div class="row g-3 mb-4">
        @foreach($dashboardStats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dash-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="dash-label">{{ $stat['label'] }}</div>
                                <div class="dash-value">{{ number_format((float) ($stat['value'] ?? 0), 0, ',', '.') }}</div>
                                @if(!empty($stat['note']))<div class="text-muted mt-2" style="font-size:11px">{{ $stat['note'] }}</div>@endif
                            </div>
                            <div class="dash-icon"><i class="{{ $stat['icon'] ?? 'bx bx-bar-chart-alt-2' }}"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            <div class="dash-panel p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="dash-section">Kondisi Persediaan Item</h3>
                        <div class="dash-section-sub">Ringkasan ketersediaan berdasarkan kategori alat.</div>
                    </div>
                    <span class="badge rounded-pill" style="background:var(--dash-soft);color:var(--dash-primary)">Inventory</span>
                </div>
                <div class="d-flex flex-wrap gap-4 mb-4">
                    <div><div class="text-muted small">Total item</div><div class="fw-bold fs-4">{{ number_format($categoryTotal,0,',','.') }}</div></div>
                    <div><div class="text-muted small">Tersedia</div><div class="fw-bold fs-4" style="color:var(--dash-primary)">{{ number_format($categoryAvailable,0,',','.') }}</div></div>
                    <div><div class="text-muted small">Tidak tersedia / digunakan</div><div class="fw-bold fs-4">{{ number_format(max(0,$categoryTotal-$categoryAvailable),0,',','.') }}</div></div>
                </div>
                @forelse($itemsByCategory ?? [] as $category)
                    @php $percent = (int) ($category->total > 0 ? round(($category->available / $category->total) * 100) : 0); @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold small">{{ $category->cat->name ?? 'Kategori tanpa nama' }}</span>
                            <span class="text-muted small">{{ $category->available }} / {{ $category->total }} tersedia</span>
                        </div>
                        <div class="dash-progress"><span style="width:{{ $percent }}%"></span></div>
                    </div>
                @empty
                    <div class="text-muted small py-3">Belum ada data kategori item untuk ditampilkan.</div>
                @endforelse
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="dash-panel p-3 p-lg-4 h-100">
                <h3 class="dash-section">Perhatian Operasional</h3>
                <div class="dash-section-sub mb-3">Angka yang perlu dipantau dalam aktivitas harian.</div>
                <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                    <div><div class="fw-semibold small">Rental mendekati akhir</div><div class="text-muted" style="font-size:11px">Jatuh tempo dalam 3 hari</div></div>
                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">{{ number_format((float)($jumlah ?? 0),0,',','.') }}</span>
                </div>
                @if(isset($problem))
                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                        <div><div class="fw-semibold small">Rental bermasalah</div><div class="text-muted" style="font-size:11px">Perlu pemeriksaan / tindak lanjut</div></div>
                        <span class="badge rounded-pill bg-danger px-3 py-2">{{ number_format((float)$problem,0,',','.') }}</span>
                    </div>
                @endif
                @if(isset($maintenance))
                    <div class="d-flex align-items-center justify-content-between py-3">
                        <div><div class="fw-semibold small">Dalam perawatan</div><div class="text-muted" style="font-size:11px">Item yang tercatat dalam perawatan</div></div>
                        <span class="badge rounded-pill bg-info text-dark px-3 py-2">{{ number_format((float)$maintenance,0,',','.') }}</span>
                    </div>
                @endif
                @if(!empty($dashboardNote))
                    <div class="mt-2 p-3 rounded-3" style="background:var(--dash-soft);color:var(--dash-primary);font-size:12px">{{ $dashboardNote }}</div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($dashboardShortcuts))
        <div class="mt-4">
            <div class="mb-3"><h3 class="dash-section">Akses Cepat</h3><div class="dash-section-sub">Menu yang paling relevan dengan tanggung jawab {{ strtolower($dashboardRole ?? 'pengguna') }}.</div></div>
            <div class="row g-3">
                @foreach($dashboardShortcuts as $shortcut)
                    @if(!empty($shortcut['route']) && \Illuminate\Support\Facades\Route::has($shortcut['route']))
                        <div class="col-12 col-sm-6 col-xl-3">
                            <a class="dash-shortcut" href="{{ route($shortcut['route']) }}">
                                <i class="{{ $shortcut['icon'] ?? 'bx bx-link' }}"></i>
                                <span class="fw-semibold small">{{ $shortcut['label'] }}<small>{{ $shortcut['description'] ?? 'Buka halaman' }}</small></span>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>
