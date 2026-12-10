@extends('layouts.app')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $badge = [
        'Kedaluwarsa' => 'bg-red-100 text-red-700',
        'Habis'       => 'bg-gray-200 text-gray-700',
        'Hampir exp'  => 'bg-amber-100 text-amber-800',
        'Menipis'     => 'bg-orange-100 text-orange-700',
    ];
@endphp

<div class="p-4 lg:p-6 xl:p-8 bg-gray-50 min-h-screen">

    <!-- Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-[#FFD95E] px-6 pt-6 pb-10 flex flex-wrap items-start justify-between gap-4">
        <!-- Ilustrasi banner -->
        <svg viewBox="0 0 300 150" class="hidden xl:block absolute right-56 top-2 h-36 w-auto pointer-events-none" aria-hidden="true">
            <g fill="#fff" stroke="#17352E" stroke-width="2.4" stroke-linejoin="round">
                <path d="M20 52a11 11 0 0 1 2-21 14 14 0 0 1 26-2 12 12 0 0 1 13 23z"/>
                <path d="M236 40a9 9 0 0 1 1-17 12 12 0 0 1 22-2 10 10 0 0 1 11 19z"/>
            </g>
            <!-- salib medis -->
            <circle cx="70" cy="95" r="30" fill="#1E8A5A" stroke="#17352E" stroke-width="3"/>
            <path d="M70 80v30M55 95h30" stroke="#fff" stroke-width="9" stroke-linecap="round"/>
            <!-- botol -->
            <rect x="124" y="64" width="46" height="62" rx="9" fill="#A9D9FF" stroke="#17352E" stroke-width="3"/>
            <rect x="128" y="48" width="38" height="20" rx="5" fill="#FF8E7B" stroke="#17352E" stroke-width="3"/>
            <rect x="131" y="80" width="32" height="30" rx="5" fill="#fff" stroke="#17352E" stroke-width="2.4"/>
            <path d="M147 85v20M137 95h20" stroke="#1E8A5A" stroke-width="4.5" stroke-linecap="round"/>
            <!-- kapsul -->
            <g transform="rotate(-25 215 100)">
                <rect x="190" y="90" width="50" height="22" rx="11" fill="#fff" stroke="#17352E" stroke-width="3"/>
                <path d="M201 90h12v22h-12a11 11 0 0 1 0-22z" fill="#FF8E7B" stroke="#17352E" stroke-width="3" stroke-linejoin="round"/>
                <path d="M213 90v22" stroke="#17352E" stroke-width="2.6"/>
            </g>
            <g transform="rotate(20 255 122)">
                <rect x="236" y="114" width="40" height="18" rx="9" fill="#DCCBFF" stroke="#17352E" stroke-width="3"/>
                <path d="M256 114v18" stroke="#17352E" stroke-width="2.4"/>
            </g>
            <!-- bintang & hiasan -->
            <path d="M104 22l3.4 8 8 3.4-8 3.4-3.4 8-3.4-8-8-3.4 8-3.4z" fill="#fff" stroke="#17352E" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M190 24v12M184 30h12" stroke="#17352E" stroke-width="3" stroke-linecap="round"/>
            <circle cx="22" cy="120" r="4" fill="#FF8E7B" stroke="#17352E" stroke-width="2.2"/>
            <circle cx="290" cy="80" r="3.5" fill="#fff" stroke="#17352E" stroke-width="2"/>
        </svg>
        <div>
            <h1 class="text-3xl font-bold text-[#17352E]">Dashboard</h1>
            <p class="text-sm font-bold text-[#17352E]/80 mt-2">Ringkasan apotek · {{ $tanggal }}</p>
            <label class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-[#17352E] cursor-pointer select-none">
                <input type="checkbox" id="autoRefresh" class="rounded">
                <span id="autoRefreshInfo">Pembaruan otomatis</span>
            </label>
        </div>
        <a href="{{ route('penjualan.index') }}"
           class="relative bg-white text-[#17352E] px-4 py-2.5 rounded-xl text-sm hover:bg-[#FFFBEA] transition whitespace-nowrap">
            + Penjualan Baru
        </a>
    </div>

    <!-- 4 kartu ringkas (di bawah banner, tidak lagi menumpuk) -->
    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <a href="{{ route('stok.index') }}" class="bg-[#D4F1E2] rounded-2xl p-5 transition">
            <div class="flex items-start justify-between">
                <span class="text-sm text-gray-600">Total Obat</span>
                <span class="w-9 h-9 rounded-lg bg-white flex items-center justify-center">💊</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mt-3">{{ number_format($ringkas['totalObat'], 0, ',', '.') }}</div>
            <p class="text-xs text-gray-500 mt-1">{{ $ringkas['kategori'] }} kategori</p>
        </a>

        <a href="{{ route('stok.index') }}" class="bg-[#FFE3CC] rounded-2xl p-5 transition">
            <div class="flex items-start justify-between">
                <span class="text-sm text-gray-600">Stok Menipis</span>
                <span class="w-9 h-9 rounded-lg bg-white flex items-center justify-center">📉</span>
            </div>
            <div class="text-3xl font-bold {{ $ringkas['menipis'] > 0 ? 'text-orange-600' : 'text-gray-900' }} mt-3">{{ number_format($ringkas['menipis'], 0, ',', '.') }}</div>
            <p class="text-xs text-gray-500 mt-1">{{ number_format($ringkas['habis'], 0, ',', '.') }} habis · batas ≤ {{ $stokMenipis }}</p>
        </a>

        <a href="{{ route('stok.index') }}" class="bg-[#FFF1B8] rounded-2xl p-5 transition">
            <div class="flex items-start justify-between">
                <span class="text-sm text-gray-600">Hampir Kedaluwarsa</span>
                <span class="w-9 h-9 rounded-lg bg-white flex items-center justify-center">⏳</span>
            </div>
            <div class="text-3xl font-bold {{ $ringkas['hampirExp'] > 0 ? 'text-amber-600' : 'text-gray-900' }} mt-3">{{ number_format($ringkas['hampirExp'], 0, ',', '.') }}</div>
            <p class="text-xs mt-1 {{ $ringkas['sudahExp'] > 0 ? 'text-red-600 font-medium' : 'text-gray-500' }}">{{ number_format($ringkas['sudahExp'], 0, ',', '.') }} sudah kedaluwarsa</p>
        </a>

        <a href="{{ route('penjualan.index') }}" class="bg-[#D3E9FF] rounded-2xl p-5 transition">
            <div class="flex items-start justify-between">
                <span class="text-sm text-gray-600">Penjualan Hari Ini</span>
                <span class="w-9 h-9 rounded-lg bg-white flex items-center justify-center">💰</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mt-3">{{ $rp($ringkas['penjualan']) }}</div>
            <p class="text-xs text-gray-500 mt-1">{{ $ringkas['transaksi'] }} transaksi</p>
        </a>
    </div>

    <!-- Tabel: obat perlu perhatian -->
    <section class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800">Obat Perlu Perhatian</h2>
                <p class="text-xs text-gray-500">Kedaluwarsa, habis, hampir kedaluwarsa, dan stok menipis</p>
            </div>
            <a href="{{ route('stok.index') }}" class="text-sm text-[#0F766E] font-medium hover:underline whitespace-nowrap">Lihat semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Obat</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Stok</th>
                        <th class="px-5 py-3 font-semibold whitespace-nowrap">Expired Terdekat</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($perhatian as $o)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="font-semibold text-gray-800">{{ $o['nama'] }}</div>
                                <div class="text-xs text-gray-500">{{ $o['jenis'] }}</div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $o['kategori'] ?: '-' }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 font-semibold {{ $o['stok'] <= $stokMenipis ? 'text-orange-600' : 'text-gray-800' }}">{{ $o['stok'] }}</span>
                                    <div class="w-24 h-1.5 rounded-full bg-gray-100 overflow-hidden">
                                        <div class="h-full rounded-full {{ $o['stok'] <= $stokMenipis ? 'bg-red-500' : ($o['stok'] <= 20 ? 'bg-amber-400' : 'bg-emerald-500') }}"
                                             style="width: {{ max($o['persen'], $o['stok'] > 0 ? 4 : 0) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                @if($o['exp'])
                                    <div class="text-gray-800">{{ $o['exp']->format('d/m/Y') }}</div>
                                    <div class="text-xs {{ $o['hari'] < 0 ? 'text-red-600' : 'text-gray-500' }}">
                                        @if($o['hari'] < 0) lewat {{ abs($o['hari']) }} hari
                                        @elseif($o['hari'] === 0) hari ini
                                        @else {{ $o['hari'] }} hari lagi @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($o['status'] as $s)
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[$s] }}">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Tidak ada obat yang perlu perhatian saat ini. 🎉</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Dua panel bawah -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Penjualan 7 hari + skrining hari ini -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="font-semibold text-gray-800">Penjualan 7 Hari Terakhir</h2>
                    <p class="text-xs text-gray-500">Total {{ $rp($totalMinggu) }}</p>
                </div>
                <a href="{{ route('penjualan.index') }}" class="text-sm text-[#0F766E] font-medium hover:underline whitespace-nowrap">Lihat penjualan →</a>
            </div>
            <div class="relative h-56"><canvas id="grafikPenjualan"></canvas></div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-500 mb-2">Skrining alergi hari ini</p>
                <div class="flex flex-wrap gap-2 text-sm">
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium">Aman {{ $skrining['aman'] }}</span>
                    <span class="px-3 py-1 rounded-full {{ $skrining['peringatan'] > 0 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }} font-medium">Peringatan {{ $skrining['peringatan'] }}</span>
                    <span class="px-3 py-1 rounded-full {{ $skrining['perlu_verifikasi'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-500' }} font-medium">Perlu verifikasi {{ $skrining['perlu_verifikasi'] }}</span>
                </div>
            </div>
        </section>

        <!-- Kondisi ruang -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="font-semibold text-gray-800">Kondisi Ruang Penyimpanan</h2>
                    <p class="text-xs text-gray-500">
                        @if($sensor) {{ $sensor['lokasi'] }} · diperbarui {{ $sensor['waktu'] ?? '-' }} @else Belum ada sensor @endif
                    </p>
                </div>
                <a href="{{ route('monitoring.index') }}" class="text-sm text-[#0F766E] font-medium hover:underline whitespace-nowrap">Lihat monitoring →</a>
            </div>

            @if($sensor && $sensor['suhu'] !== null)
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="p-4 rounded-xl border {{ $sensor['suhuOk'] ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }}">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">Suhu</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $sensor['suhuOk'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">{{ $sensor['suhuOk'] ? 'Normal' : 'Bahaya' }}</span>
                        </div>
                        <div class="text-2xl font-bold {{ $sensor['suhuOk'] ? 'text-emerald-700' : 'text-red-700' }}">{{ number_format($sensor['suhu'], 1) }}°C</div>
                        <div class="text-xs text-gray-500">Batas {{ $sensor['batas']['suhu'][0] }}–{{ $sensor['batas']['suhu'][1] }}°C</div>
                    </div>
                    <div class="p-4 rounded-xl border {{ $sensor['lembapOk'] ? 'bg-blue-50 border-blue-200' : 'bg-red-50 border-red-200' }}">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">Kelembapan</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $sensor['lembapOk'] ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700' }}">{{ $sensor['lembapOk'] ? 'Normal' : 'Bahaya' }}</span>
                        </div>
                        <div class="text-2xl font-bold {{ $sensor['lembapOk'] ? 'text-blue-700' : 'text-red-700' }}">{{ number_format($sensor['lembap'], 1) }}%</div>
                        <div class="text-xs text-gray-500">Batas {{ $sensor['batas']['lembap'][0] }}–{{ $sensor['batas']['lembap'][1] }}%</div>
                    </div>
                </div>
                <div class="relative h-44"><canvas id="grafikSensor"></canvas></div>
            @else
                <div class="py-16 text-center text-sm text-gray-400">
                    Belum ada data sensor. Buka halaman Monitoring untuk menjalankan simulasi.
                </div>
            @endif
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family = "'Nunito', sans-serif";
        Chart.defaults.font.weight = '700';
        Chart.defaults.color = '#17352E'; // CDN tidak terjangkau: halaman tetap tampil tanpa grafik

        const singkat = (v) => v >= 1e6 ? (v / 1e6) + ' jt' : (v >= 1e3 ? (v / 1e3) + ' rb' : v);

        // Penjualan 7 hari
        const P = @json($grafikPenjualan);
        const elP = document.getElementById('grafikPenjualan');
        if (elP) {
            new Chart(elP, {
                type: 'bar',
                data: { labels: P.labels, datasets: [{ label: 'Penjualan', data: P.nilai, backgroundColor: '#FFD95E', borderColor: '#17352E', borderWidth: 2, borderRadius: 8, maxBarThickness: 40 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => 'Rp ' + Math.round(c.parsed.y).toLocaleString('id-ID') } } },
                    scales: { y: { beginAtZero: true, ticks: { callback: singkat } } },
                },
            });
        }

        // Suhu & kelembapan
        const S = @json($sensor['grafik'] ?? null);
        const elS = document.getElementById('grafikSensor');
        if (elS && S && S.labels.length) {
            new Chart(elS, {
                type: 'line',
                data: { labels: S.labels, datasets: [
                    { label: 'Suhu (°C)', data: S.suhu, borderColor: '#1E8A5A', borderWidth: 3, backgroundColor: '#1E8A5A22', tension: 0.3, pointRadius: S.labels.length > 40 ? 0 : 2, yAxisID: 'y' },
                    { label: 'Kelembapan (%)', data: S.lembap, borderColor: '#2F7FC1', borderWidth: 3, tension: 0.3, pointRadius: S.labels.length > 40 ? 0 : 2, yAxisID: 'y1' },
                ]},
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
                    scales: {
                        x: { ticks: { maxTicksLimit: 6 } },
                        y: { position: 'left', title: { display: false } },
                        y1: { position: 'right', grid: { drawOnChartArea: false } },
                    },
                },
            });
        }
    })();
</script>

<script>
    // Pembaruan otomatis: memuat ulang halaman tiap JEDA detik
    (function () {
        const JEDA = 30; // detik
        const KUNCI = 'autoRefresh:' + location.pathname;
        const cb = document.getElementById('autoRefresh');
        const info = document.getElementById('autoRefreshInfo');
        if (!cb || !info) return;

        let aktif = true;
        try { aktif = localStorage.getItem(KUNCI) !== 'off'; } catch (e) {}
        cb.checked = aktif;
        const dimuat = Date.now();

        cb.addEventListener('change', () => {
            try { localStorage.setItem(KUNCI, cb.checked ? 'on' : 'off'); } catch (e) {}
            tampil();
        });

        // Tunda pembaruan saat jendela pengaturan terbuka atau pengguna sedang mengisi kolom
        function sibuk() {
            const modal = document.getElementById('modalBatas');
            if (modal && !modal.classList.contains('hidden')) return true;
            const a = document.activeElement;
            if (!a || a === cb) return false;
            return a.tagName === 'TEXTAREA' || a.tagName === 'SELECT' || (a.tagName === 'INPUT' && a.type !== 'checkbox');
        }

        function tampil() {
            const sisa = Math.max(0, JEDA - Math.floor((Date.now() - dimuat) / 1000));
            if (!cb.checked) info.textContent = 'Pembaruan otomatis mati';
            else if (sisa === 0 && sibuk()) info.textContent = 'Pembaruan ditunda (sedang diisi)';
            else info.textContent = 'Pembaruan otomatis dalam ' + sisa + ' dtk';
        }

        setInterval(() => {
            tampil();
            const lewat = (Date.now() - dimuat) / 1000 >= JEDA;
            if (cb.checked && lewat && !document.hidden && !sibuk()) location.reload();
        }, 1000);
        tampil();
    })();
</script>
@endsection