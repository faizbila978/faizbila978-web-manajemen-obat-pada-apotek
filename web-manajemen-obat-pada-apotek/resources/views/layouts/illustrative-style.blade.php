{{-- Tema "Illustrative Design": outline tebal, bayangan offset, warna pastel, font bulat.
     Di-include di <head> layouts.app & layouts.auth. Semua selector diawali "body"
     supaya menang atas utility Tailwind CDN tanpa mengubah markup tiap halaman. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
    --ink:#17352E;      /* warna garis & teks utama */
    --paper:#FFF6E3;    /* kertas krem */
    --mint:#CDEFDD;
    --leaf:#1E8A5A;
    --leaf-dark:#17714A;
    --sun:#FFD95E;
    --coral:#FF8E7B;
    --sky:#A9D9FF;
    --lav:#DCCBFF;
    --peach:#FFE3CC;
}

/* ===== Dasar ===== */
body, body.font-sans, body.bg-gray-50{
    font-family:'Nunito',ui-sans-serif,system-ui,sans-serif;
    color:var(--ink);
    background:
        radial-gradient(rgba(23,53,46,.13) 1.6px, transparent 1.7px) 0 0/24px 24px,
        var(--paper);
}
body main.bg-gray-50, body .bg-gray-50.min-h-screen{ background:transparent; }
body h1, body h2, body h3{ font-family:'Fredoka','Nunito',sans-serif; letter-spacing:.2px; }
body ::selection{ background:var(--sun); color:var(--ink); }

/* judul halaman: garis bergelombang ala coretan tangan */
body h1{ position:relative; display:inline-block; padding-bottom:10px; }
body h1::after{
    content:""; position:absolute; left:0; right:0; bottom:0; height:8px;
    background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='8' viewBox='0 0 24 8'%3E%3Cpath d='M0 4 Q6 0 12 4 T24 4' fill='none' stroke='%23FF8E7B' stroke-width='2.6' stroke-linecap='round'/%3E%3C/svg%3E") repeat-x;
    background-size:24px 8px;
}

/* scrollbar */
body ::-webkit-scrollbar{ width:14px; height:14px; }
body ::-webkit-scrollbar-track{ background:transparent; }
body ::-webkit-scrollbar-thumb{ background:var(--ink); border-radius:10px; border:3px solid var(--paper); }

/* ===== Kartu / panel / modal ===== */
body .rounded-2xl{
    border:2px solid var(--ink) !important;
    border-radius:22px;
    box-shadow:5px 5px 0 var(--ink);
}
body .fixed .rounded-2xl{ box-shadow:8px 8px 0 var(--ink); }
body a.rounded-2xl{ transition:transform .15s, box-shadow .15s; }
body a.rounded-2xl:hover{ transform:translate(-2px,-2px); box-shadow:8px 8px 0 var(--ink); }
body .rounded-2xl.border-red-400{ border-color:#D6402B !important; box-shadow:5px 5px 0 #D6402B; background:#FFF1EE; }

/* kotak info / notifikasi / daftar */
body .rounded-xl.border{ border-width:2px; border-color:var(--ink); }
body .rounded-xl.border-red-200{ border-color:#D6402B; }
body .rounded-xl.border-amber-300{ border-color:#C98A00; }
body .rounded-xl.border-emerald-200{ border-color:var(--leaf); }
body .rounded-xl.border-blue-200{ border-color:#2F7FC1; }
body .rounded-lg.border{ border-width:2px; border-color:var(--ink); font-weight:700; }

/* pemisah */
body .divide-y > :not([hidden]) ~ :not([hidden]){ border-top:2px dashed rgba(23,53,46,.22) !important; }
body .border-b.border-gray-100, body .border-t.border-gray-100{ border-style:dashed; border-color:rgba(23,53,46,.3); }

/* ===== Tombol ===== */
body button.rounded-xl, body a.rounded-xl[class*="bg-"], body button.rounded-full{
    border:2px solid var(--ink);
    box-shadow:3px 3px 0 var(--ink);
    font-weight:800;
    transition:transform .12s, box-shadow .12s, background-color .12s;
}
body button.rounded-xl:hover, body a.rounded-xl[class*="bg-"]:hover{ transform:translate(-1px,-1px); box-shadow:4px 4px 0 var(--ink); }
body button.rounded-xl:active, body a.rounded-xl[class*="bg-"]:active{ transform:translate(2px,2px); box-shadow:1px 1px 0 var(--ink); }
body button:disabled{ box-shadow:none !important; transform:none !important; border-color:#9FB0AA !important; cursor:not-allowed; }
body button.rounded-full{ box-shadow:2px 2px 0 var(--ink); }

body .bg-\[\#0d2e26\]{ background:var(--leaf); color:#fff; }
body .hover\:bg-\[\#133d33\]:hover, body .hover\:bg-\[\#174638\]:hover{ background:var(--leaf-dark); }
body .bg-\[\#15803D\], body .bg-emerald-600{ background:var(--leaf); color:#fff; }
body .hover\:bg-\[\#166534\]:hover{ background:var(--leaf-dark); }
body .bg-amber-600{ background:var(--sun); color:var(--ink); }
body .hover\:bg-amber-700:hover{ background:#FFC83A; }
body .bg-blue-600{ background:var(--sky); color:var(--ink); }
body .hover\:bg-blue-700:hover{ background:#86C8F7; }
body .bg-red-600{ background:var(--coral); color:var(--ink); }
body .hover\:bg-red-700:hover{ background:#FF7A63; }

/* ===== Form ===== */
body input:not([type=checkbox]):not([type=radio]):not([type=range]):not([type=hidden]), body select, body textarea{
    border:2px solid var(--ink);
    border-radius:14px;
    background:#fff;
}
body input::placeholder, body textarea::placeholder{ color:#7C948C; }
body input:focus, body select:focus, body textarea:focus{
    outline:none !important;
    border-color:var(--ink) !important;
    box-shadow:4px 4px 0 var(--sun) !important;
}
body input[type=checkbox], body input[type=radio]{ accent-color:var(--leaf); }
body label{ font-weight:700; }

/* ===== Tabel ===== */
body thead, body thead tr, body thead th{ background:#FFF0B3 !important; color:var(--ink) !important; }
body thead th{ border-bottom:2px solid var(--ink); font-family:'Fredoka',sans-serif; font-weight:600; }
body tbody tr.hover\:bg-gray-50:hover{ background:#EAF8F0; }
body td{ color:var(--ink); }

/* ===== Lencana / label kecil ===== */
body span.rounded-full.font-semibold, body span.rounded-full.font-bold, body span.rounded-full.font-medium,
body span.inline-flex.rounded-full{ border:1.5px solid var(--ink); }
body span.rounded.font-bold{ border:1.5px solid var(--ink); }
body .w-9.h-9.rounded-lg{ border:2px solid var(--ink); box-shadow:2px 2px 0 var(--ink); }
body .h-1\.5.rounded-full{ height:10px; border:1.5px solid var(--ink); background:#fff; }

/* ===== Tautan ===== */
body a.hover\:underline:hover{ text-decoration:underline wavy var(--coral); text-underline-offset:5px; }
body .text-\[\#0F766E\]{ color:var(--leaf-dark); font-weight:800; }

/* ===== Overlay modal ===== */
body .bg-black\/50{ background:rgba(23,53,46,.55); }

/* ===== Sidebar ilustratif ===== */
.ill-sidebar{
    background:
        radial-gradient(rgba(23,53,46,.10) 1.5px, transparent 1.6px) 0 0/18px 18px,
        var(--mint);
    border-right:3px solid var(--ink);
    color:var(--ink);
}
.nav-sticker{
    display:flex; align-items:center; gap:.7rem;
    padding:.5rem .7rem; border-radius:18px;
    background:#fff; border:2px solid var(--ink);
    box-shadow:3px 3px 0 var(--ink);
    font-weight:800; color:var(--ink);
    transition:transform .12s, box-shadow .12s, background-color .12s;
}
.nav-sticker:hover{ transform:translate(-1px,-1px); box-shadow:4px 4px 0 var(--ink); background:#FFFBEA; }
.nav-sticker:active{ transform:translate(2px,2px); box-shadow:1px 1px 0 var(--ink); }
.nav-sticker.is-active{ background:var(--sun); box-shadow:5px 5px 0 var(--ink); }
.nav-ic{
    width:32px; height:32px; flex:none; border-radius:11px;
    border:2px solid var(--ink); background:var(--ic,#fff);
    display:grid; place-items:center;
}
.nav-ic svg{ width:18px; height:18px; stroke:var(--ink); fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
.nav-dot{ margin-left:auto; width:12px; height:12px; border-radius:999px; background:var(--coral); border:2px solid var(--ink); }

/* ===== Cetak struk: tanpa hiasan ===== */
@media print{
    body{ background:#fff !important; }
    body *{ box-shadow:none !important; }
    body #areaCetakStruk{ border:0 !important; }
}
</style>
