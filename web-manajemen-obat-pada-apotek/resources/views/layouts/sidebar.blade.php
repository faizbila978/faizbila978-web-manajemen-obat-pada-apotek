<!-- resources/views/layouts/sidebar.blade.php : sidebar gaya ilustratif -->
<aside id="sidebar" class="ill-sidebar fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] -translate-x-full transition-transform duration-300 ease-in-out lg:static lg:z-auto lg:translate-x-0 lg:w-60 xl:w-64 shrink-0 h-screen overflow-y-auto p-4 flex flex-col gap-2">

    <!-- Brand: maskot kapsul + nama apotek -->
    <div class="flex items-center gap-3 px-1 py-2 mb-3">
        <svg viewBox="0 0 48 48" class="w-12 h-12 shrink-0" aria-hidden="true">
            <g transform="rotate(-35 24 24)">
                <path d="M17 14h7v20h-7a10 10 0 0 1 0-20z" fill="#FF8E7B"/>
                <rect x="7" y="14" width="34" height="20" rx="10" fill="none" stroke="#17352E" stroke-width="2.8"/>
                <path d="M24 14v20" stroke="#17352E" stroke-width="2.4"/>
                <rect x="9" y="16" width="30" height="20" rx="10" fill="none"/>
                <circle cx="18" cy="22" r="1.7" fill="#17352E"/>
                <circle cx="30" cy="22" r="1.7" fill="#17352E"/>
                <path d="M20.5 27q3.5 3.2 7 0" fill="none" stroke="#17352E" stroke-width="2" stroke-linecap="round"/>
                <circle cx="14.5" cy="27" r="2" fill="#FFB3A5"/>
                <circle cx="33.5" cy="27" r="2" fill="#FFB3A5"/>
            </g>
        </svg>
        <div class="leading-tight flex-1">
            <div class="font-bold text-lg" style="font-family:'Fredoka',sans-serif">Apotek Farmasi 57</div>
            <div class="text-xs font-bold text-[#17352E]/70">Manajemen Obat</div>
        </div>
        <!-- Tombol tutup (hanya di layar kecil) -->
        <button type="button" onclick="tutupSidebar()" aria-label="Tutup menu"
                class="lg:hidden w-9 h-9 rounded-full bg-white border-2 border-[#17352E] flex items-center justify-center hover:bg-[#FFD95E] transition">
            <svg class="w-4 h-4" fill="none" stroke="#17352E" stroke-width="2.6" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex flex-col gap-3">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="nav-sticker {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
            <span class="nav-ic" style="--ic:#A9D9FF">
                <svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            </span>
            <span>Dashboard</span>
            @if(request()->routeIs('dashboard')) <span class="nav-dot"></span> @endif
        </a>

        <!-- Stok & Mutasi -->
        <a href="{{ route('stok.index') }}" class="nav-sticker {{ request()->routeIs('stok.*') ? 'is-active' : '' }}">
            <span class="nav-ic" style="--ic:#FFE3CC">
                <svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg>
            </span>
            <span>Stok &amp; Mutasi</span>
            @if(request()->routeIs('stok.*')) <span class="nav-dot"></span> @endif
        </a>

        <!-- Penjualan (termasuk skrining alergi) -->
        <a href="{{ route('penjualan.index') }}" class="nav-sticker {{ request()->routeIs('penjualan.*') ? 'is-active' : '' }}">
            <span class="nav-ic" style="--ic:#DCCBFF">
                <svg viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h10.2L20 7H6"/><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg>
            </span>
            <span>Penjualan</span>
            @if(request()->routeIs('penjualan.*')) <span class="nav-dot"></span> @endif
        </a>

        <!-- Monitoring -->
        <a href="{{ route('monitoring.index') }}" class="nav-sticker {{ request()->routeIs('monitoring.*') ? 'is-active' : '' }}">
            <span class="nav-ic" style="--ic:#BFEBD3">
                <svg viewBox="0 0 24 24"><path d="M14 14.76V4a2 2 0 0 0-4 0v10.76a4 4 0 1 0 4 0z"/></svg>
            </span>
            <span>Monitoring</span>
            @if(request()->routeIs('monitoring.*')) <span class="nav-dot"></span> @endif
        </a>

        <!-- Pengaturan (Kategori & Jenis) -->
        <a href="{{ route('master.index') }}" class="nav-sticker {{ request()->routeIs('master.*') ? 'is-active' : '' }}">
            <span class="nav-ic" style="--ic:#FFF0B3">
                <svg viewBox="0 0 24 24"><path d="M4 6h8M18 6h2M4 12h2M12 12h8M4 18h10M20 18h0"/><circle cx="15" cy="6" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="17" cy="18" r="2"/></svg>
            </span>
            <span>Pengaturan</span>
            @if(request()->routeIs('master.*')) <span class="nav-dot"></span> @endif
        </a>
    </nav>

    <!-- Ilustrasi pojok bawah: tanaman, botol obat, kapsul -->
    <div class="mt-auto pt-4" aria-hidden="true">
        <svg viewBox="0 0 220 130" class="w-full h-auto">
            <ellipse cx="110" cy="118" rx="98" ry="8" fill="#17352E" opacity=".12"/>
            <!-- awan -->
            <g fill="#fff" stroke="#17352E" stroke-width="2.2" stroke-linejoin="round">
                <path d="M150 34a10 10 0 0 1 2-19 13 13 0 0 1 24-2 11 11 0 0 1 12 21z"/>
            </g>
            <!-- tanaman -->
            <path d="M40 100c-14-8-16-28-6-38 12 4 18 20 6 38z" fill="#2FA36B" stroke="#17352E" stroke-width="2.4" stroke-linejoin="round"/>
            <path d="M40 100c12-6 20-22 12-38-12 4-18 22-12 38z" fill="#46C28A" stroke="#17352E" stroke-width="2.4" stroke-linejoin="round"/>
            <path d="M40 100V72" stroke="#17352E" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M24 100h32l-4 18H28z" fill="#FF8E7B" stroke="#17352E" stroke-width="2.6" stroke-linejoin="round"/>
            <path d="M22 100h36" stroke="#17352E" stroke-width="3.2" stroke-linecap="round"/>
            <!-- botol obat -->
            <rect x="82" y="58" width="44" height="58" rx="9" fill="#A9D9FF" stroke="#17352E" stroke-width="2.6"/>
            <rect x="86" y="44" width="36" height="18" rx="5" fill="#FFD95E" stroke="#17352E" stroke-width="2.6"/>
            <rect x="89" y="72" width="30" height="28" rx="5" fill="#fff" stroke="#17352E" stroke-width="2.2"/>
            <path d="M104 77v18M95 86h18" stroke="#FF8E7B" stroke-width="4.5" stroke-linecap="round"/>
            <!-- kapsul -->
            <g transform="rotate(-28 160 98)">
                <rect x="138" y="88" width="44" height="20" rx="10" fill="#fff" stroke="#17352E" stroke-width="2.6"/>
                <path d="M148 88h10v20h-10a10 10 0 0 1 0-20z" fill="#FF8E7B" stroke="#17352E" stroke-width="2.6" stroke-linejoin="round"/>
                <path d="M158 88v20" stroke="#17352E" stroke-width="2.4"/>
            </g>
            <!-- bintang & plus -->
            <path d="M190 62l3 7 7 3-7 3-3 7-3-7-7-3 7-3z" fill="#FFD95E" stroke="#17352E" stroke-width="2" stroke-linejoin="round"/>
            <path d="M68 28v10M63 33h10" stroke="#17352E" stroke-width="2.6" stroke-linecap="round"/>
            <circle cx="14" cy="42" r="3" fill="#FF8E7B" stroke="#17352E" stroke-width="2"/>
        </svg>
    </div>

    <!-- Form Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST" class="mt-1">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF8E7B] text-[#17352E] hover:bg-[#FF7A63] transition">
            <svg class="w-5 h-5" fill="none" stroke="#17352E" stroke-width="2.4" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
            Logout
        </button>
    </form>
</aside>
