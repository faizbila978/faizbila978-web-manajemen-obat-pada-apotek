<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Apotek</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.illustrative-style')
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- Overlay gelap (hanya muncul saat menu dibuka di layar kecil) -->
    <div id="sidebarOverlay" onclick="tutupSidebar()"
         class="fixed inset-0 z-40 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

    <!-- Sidebar Navigasi: laci geser di layar kecil, tetap tampil di layar lebar (lg ke atas) -->
    @include('layouts.sidebar')

    <!-- Konten Utama -->
    <main class="flex-1 min-w-0 h-screen overflow-y-auto bg-gray-50">

        <!-- Top bar dengan tombol hamburger (hanya di layar kecil) -->
        <header class="lg:hidden sticky top-0 z-30 flex items-center gap-3 px-4 py-3 bg-[#CDEFDD] border-b-[3px] border-[#17352E]">
            <button type="button" onclick="bukaSidebar()" aria-label="Buka menu"
                    class="w-10 h-10 rounded-full bg-white border-2 border-[#17352E] hover:bg-[#FFD95E] flex items-center justify-center text-[#17352E] transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <span class="font-bold text-[#17352E] text-lg" style="font-family:'Fredoka',sans-serif">Apotek Farmasi 57</span>
        </header>

        <div class="w-full max-w-[1600px] mx-auto">
            @yield('content')
        </div>
    </main>

    <script>
        const sidebarEl = document.getElementById('sidebar');
        const overlayEl = document.getElementById('sidebarOverlay');

        function bukaSidebar() {
            sidebarEl.classList.remove('-translate-x-full');
            overlayEl.classList.remove('opacity-0', 'pointer-events-none');
        }
        function tutupSidebar() {
            sidebarEl.classList.add('-translate-x-full');
            overlayEl.classList.add('opacity-0', 'pointer-events-none');
        }
        // Tutup dengan tombol Esc
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupSidebar(); });
        // Reset kondisi saat jendela dilebarkan ke ukuran desktop
        window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { if (e.matches) tutupSidebar(); });
    </script>

</body>
</html>