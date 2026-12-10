@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-5xl grid lg:grid-cols-2 gap-10 items-center">

        <!-- Ilustrasi (hanya di layar lebar) -->
        <div class="hidden lg:block">
            @include('auth._scene')
            <h1 class="text-4xl font-bold mt-4">Selamat datang kembali!</h1>
            <p class="font-bold text-[#17352E]/75 mt-4">Masuk untuk mengelola stok obat, penjualan, dan memantau kondisi ruang penyimpanan apotek.</p>
        </div>

        <div class="bg-white p-8 rounded-2xl w-full max-w-md mx-auto">
        <div class="flex items-center gap-3 mb-1">
            <svg viewBox="0 0 48 48" class="w-14 h-14" aria-hidden="true">
                <g transform="rotate(-35 24 24)">
                    <path d="M17 14h7v20h-7a10 10 0 0 1 0-20z" fill="#FF8E7B"/>
                    <rect x="7" y="14" width="34" height="20" rx="10" fill="none" stroke="#17352E" stroke-width="2.8"/>
                    <path d="M24 14v20" stroke="#17352E" stroke-width="2.4"/>
                    <circle cx="18" cy="22" r="1.7" fill="#17352E"/><circle cx="30" cy="22" r="1.7" fill="#17352E"/>
                    <path d="M20.5 27q3.5 3.2 7 0" fill="none" stroke="#17352E" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="14.5" cy="27" r="2" fill="#FFB3A5"/><circle cx="33.5" cy="27" r="2" fill="#FFB3A5"/>
                </g>
            </svg>
            <h2 class="text-2xl font-bold text-[#17352E]">Login Admin</h2>
        </div>
        <p class="text-sm font-bold text-gray-500 mb-6">Silakan masuk menggunakan akun terdaftar.</p>

        @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 text-emerald-800 text-xs rounded-xl border border-emerald-200">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 p-3 bg-red-50 text-red-700 text-xs rounded-xl border border-red-200">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-[#17352E] mb-1">Email / Username</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
            </div>
            <div>
                <label class="block text-sm text-[#17352E] mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
            </div>
            <button type="submit" class="w-full py-3 bg-[#0d2e26] text-white rounded-xl text-sm hover:bg-[#133d33] transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="flex items-center gap-3 my-5">
            <div class="flex-1 h-px bg-gray-200"></div>
            <span class="text-xs text-gray-400">atau</span>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        <a href="{{ route('google.redirect') }}"
           class="w-full flex items-center justify-center gap-3 py-3 border rounded-xl text-sm text-[#17352E] hover:bg-gray-50 transition">
            <svg class="w-5 h-5" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.4c-.5 2.9-2.1 5.3-4.5 7l7.3 5.7c4.3-4 6.9-9.9 6.9-17.2z"/>
                <path fill="#FBBC05" d="M10.5 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.9-4.7l-7.9-6.1A24 24 0 0 0 0 24c0 3.9.9 7.5 2.6 10.8l7.9-6.1z"/>
                <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.3-5.7c-2 1.4-4.9 2.3-8.6 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
            </svg>
            Masuk dengan Google
        </a>

        <p class="text-xs text-center text-gray-500 mt-6">
            Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-700 font-bold hover:underline">Daftar Akun</a>
        </p>
        </div>
    </div>
</div>
@endsection