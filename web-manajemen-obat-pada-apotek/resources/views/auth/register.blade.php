@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-5xl grid lg:grid-cols-2 gap-10 items-center">

        <!-- Ilustrasi (hanya di layar lebar) -->
        <div class="hidden lg:block">
            @include('auth._scene')
            <h1 class="text-4xl font-bold mt-4">Yuk, bergabung!</h1>
            <p class="font-bold text-[#17352E]/75 mt-4">Buat akun pengelola untuk mulai mencatat stok, penjualan, dan skrining alergi dengan lebih rapi.</p>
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
                <h2 class="text-2xl font-bold text-[#17352E]">Daftar Akun</h2>
            </div>
            <p class="text-sm font-bold text-gray-500 mb-6">Isi data registrasi pengelola apotek baru.</p>

            <!-- Extend: Tampilkan pesan kesalahan validasi -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 text-red-700 text-xs rounded-xl border border-red-200 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm text-[#17352E] mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
                </div>
                <div>
                    <label class="block text-sm text-[#17352E] mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
                </div>
                <div>
                    <label class="block text-sm text-[#17352E] mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
                </div>
                <div>
                    <label class="block text-sm text-[#17352E] mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3 py-2.5 border rounded-xl text-sm outline-none">
                </div>
                <button type="submit" class="w-full py-3 bg-[#0d2e26] text-white rounded-xl text-sm hover:bg-[#133d33] transition">
                    Daftar Akun
                </button>
            </form>

            <p class="text-xs text-center text-gray-500 mt-6">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-emerald-700 font-bold hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
