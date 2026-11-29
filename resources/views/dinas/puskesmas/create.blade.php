@extends('layouts.app')

@section('title', '— Tambah Puskesmas')

@section('content')
<style>
    /* Hilangkan celah atas bawaan <main> agar navbar mentok paling atas seperti di Dashboard */
    @media (min-width: 1024px) {
        main:has(.dinas-sticky-header) {
            padding-top: 0 !important;
        }
    }

    /* Navbar statis mentok di paling atas & tetap diam saat di-scroll */
    .dinas-sticky-header {
        position: sticky;
        top: 0;
        z-index: 20;
        margin: 0 -1rem 1.75rem -1rem;
        background-color: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #e2e8f0;
    }
    @media (min-width: 1024px) {
        .dinas-sticky-header {
            margin: 0 -2rem 2rem -2rem;
        }
    }
</style>

<div class="pb-10">
    {{-- NAVBAR STATIS (SAMA PERSIS SEPERTI DASHBOARD & DATA PUSKESMAS) --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Puskesmas</h1>
                <p class="mt-1 text-sm text-slate-500">Masukkan informasi Puskesmas sekaligus buat akun login.</p>
            </div>

            {{-- Badge Status di Kanan Navbar --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50/80 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                    Sinkronisasi Real-Time
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>
        </div>
    </header>

    {{-- KONTEN UTAMA FORM --}}
    <div class="mx-auto max-w-4xl">
        {{-- CARD FORM UTAMA --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            {{-- Info Dinas Pengelola di Bagian Atas Card (Latar Putih, Font Teal) --}}
            <div class="border-b border-slate-100 bg-white px-6 py-4 sm:px-8">
                <div class="flex items-start gap-2.5">
                    <p class="text-sm leading-relaxed text-teal-700">
                        <span class="font-semibold">Dinas pengelola:</span>
                        {{ auth()->user()->dinasKesehatan->nama_dinas ?? auth()->user()->name ?? 'Dinas Kesehatan' }}.
                        Puskesmas ini otomatis terhubung ke Dinas dari akun yang sedang login.
                    </p>
                </div>
            </div>

            {{-- FORM INPUT --}}
            <form action="{{ route('dinas.puskesmas.store') }}" method="POST" class="p-6 sm:p-8">
                @csrf

                <div class="space-y-8">
                    {{-- BAGIAN 1: INFORMASI PUSKESMAS --}}
                    <div>
                        <h2 class="mb-5 text-base font-bold text-slate-900">Informasi Fasilitas Puskesmas</h2>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Nama Puskesmas --}}
                            <div>
                                <label for="nama_puskesmas" class="block text-sm font-semibold text-slate-800">
                                    Nama Puskesmas <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_puskesmas"
                                       name="nama_puskesmas"
                                       value="{{ old('nama_puskesmas') }}"
                                       placeholder="Contoh: Puskesmas Kedaton"
                                       required
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                @error('nama_puskesmas')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Kecamatan --}}
                            <div>
                                <label for="kecamatan" class="block text-sm font-semibold text-slate-800">
                                    Kecamatan <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="kecamatan"
                                       name="kecamatan"
                                       value="{{ old('kecamatan') }}"
                                       placeholder="Contoh: Kedaton"
                                       required
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                @error('kecamatan')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nomor Telepon --}}
                            <div class="sm:col-span-2">
                                <label for="telepon" class="block text-sm font-semibold text-slate-800">
                                    Nomor Telepon
                                </label>
                                <input type="text"
                                       id="telepon"
                                       name="telepon"
                                       value="{{ old('telepon') }}"
                                       placeholder="Contoh: 0721-123456 atau 081234567890"
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                @error('telepon')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="sm:col-span-2">
                                <label for="alamat" class="block text-sm font-semibold text-slate-800">
                                    Alamat Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="alamat"
                                          name="alamat"
                                          rows="3"
                                          placeholder="Masukkan alamat lengkap Puskesmas..."
                                          required
                                          class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- BAGIAN 2: AKUN LOGIN PUSKESMAS --}}
                    <div class="border-t border-slate-100 pt-7">
                        <h2 class="mb-5 text-base font-bold text-slate-900">Akun Login Puskesmas</h2>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Email Login Puskesmas --}}
                            <div class="sm:col-span-2">
                                <label for="email" class="block text-sm font-semibold text-slate-800">
                                    Email Login Puskesmas <span class="text-rose-500">*</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="contoh@puskesmas.go.id"
                                       required
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                <p class="mt-1.5 text-xs text-slate-500">Email ini digunakan untuk login ke akun Puskesmas.</p>
                                @error('email')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password Akun Puskesmas --}}
                            <div>
                                <label for="password" class="block text-sm font-semibold text-slate-800">
                                    Password Akun Puskesmas <span class="text-rose-500">*</span>
                                </label>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       placeholder="Minimal 8 karakter"
                                       required
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                <p class="mt-1.5 text-xs text-slate-500">Gunakan password minimal 8 karakter.</p>
                                @error('password')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-slate-800">
                                    Konfirmasi Password <span class="text-rose-500">*</span>
                                </label>
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Ulangi password"
                                       required
                                       class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL AKSI FORM --}}
                <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('dinas.puskesmas.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                        Simpan Puskesmas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection