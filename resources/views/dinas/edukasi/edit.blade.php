@extends('layouts.app')

@section('title', '— Edit Edukasi')

@section('content')
<style>
    /* Hilangkan celah atas bawaan <main> agar navbar mentok paling atas seperti halaman lainnya */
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
        margin: 0 -1rem 1.5rem -1rem;
        background-color: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #e2e8f0;
    }
    @media (min-width: 1024px) {
        .dinas-sticky-header {
            margin: 0 -2rem 1.75rem -2rem;
        }
    }
</style>

<div class="pb-10">
    {{-- NAVBAR STATIS (SAMA PERSIS SEPERTI HALAMAN DINAS LAINNYA) --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Edukasi</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui informasi kesehatan yang sudah terdaftar.</p>
            </div>

            {{-- Badge Status di Kanan Navbar --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50/80 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                    Sinkronisasi Real-Time
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>
        </div>
    </header>

    {{-- TOMBOL KEMBALI DI KIRI BAWAH NAVBAR (TANPA IKON PANAH) --}}
    <div class="mb-6 flex items-center justify-start">
        <a href="{{ route('dinas.edukasi.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
            Kembali ke Daftar Edukasi
        </a>
    </div>

    {{-- KONTEN UTAMA CARD FORM --}}
    @php
        $currentKategori = old('kategori', $edukasi->kategori ?? $edukasi->category ?? '');
        $rawTanggal = $edukasi->tanggal_publikasi ?? $edukasi->published_at ?? $edukasi->created_at ?? now();
        $currentTanggal = old('tanggal_publikasi', $rawTanggal ? \Carbon\Carbon::parse($rawTanggal)->format('Y-m-d') : '');
        $rawStatusAktif = old('status_aktif', $edukasi->status_aktif ?? ($edukasi->is_active ?? 1));
        $isAktif = in_array($rawStatusAktif, [true, 1, '1', 'aktif', 'published'], true);
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('dinas.edukasi.update', $edukasi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    {{-- Judul Edukasi --}}
                    <div class="sm:col-span-2">
                        <label for="judul" class="block text-sm font-semibold text-slate-800">
                            Judul Edukasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="judul"
                               name="judul"
                               value="{{ old('judul', $edukasi->judul ?? $edukasi->title ?? '') }}"
                               placeholder="Masukkan judul edukasi"
                               required
                               class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                        @error('judul')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-slate-800">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select id="kategori"
                                name="kategori"
                                required
                                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                            <option value="balita" {{ strtolower($currentKategori) === 'balita' ? 'selected' : '' }}>Balita</option>
                            <option value="ibu_hamil" {{ in_array(strtolower($currentKategori), ['ibu_hamil', 'ibu hamil']) ? 'selected' : '' }}>Ibu Hamil</option>
                            <option value="ibu_menyusui" {{ in_array(strtolower($currentKategori), ['ibu_menyusui', 'ibu menyusui']) ? 'selected' : '' }}>Ibu Menyusui</option>
                            <option value="gizi" {{ in_array(strtolower($currentKategori), ['gizi', 'gizi & mpasi']) ? 'selected' : '' }}>Gizi &amp; MPASI</option>
                            <option value="imunisasi" {{ strtolower($currentKategori) === 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                            <option value="lansia" {{ strtolower($currentKategori) === 'lansia' ? 'selected' : '' }}>Lansia</option>
                            <option value="umum" {{ in_array(strtolower($currentKategori), ['umum', 'kesehatan umum']) ? 'selected' : '' }}>Kesehatan Umum</option>
                            @if ($currentKategori && !in_array(strtolower($currentKategori), ['balita', 'ibu_hamil', 'ibu hamil', 'ibu_menyusui', 'ibu menyusui', 'gizi', 'gizi & mpasi', 'imunisasi', 'lansia', 'umum', 'kesehatan umum']))
                                <option value="{{ $currentKategori }}" selected>{{ ucfirst($currentKategori) }}</option>
                            @endif
                        </select>
                        @error('kategori')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Publikasi --}}
                    <div>
                        <label for="tanggal_publikasi" class="block text-sm font-semibold text-slate-800">
                            Tanggal Publikasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_publikasi"
                               name="tanggal_publikasi"
                               value="{{ $currentTanggal }}"
                               required
                               class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                        @error('tanggal_publikasi')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Isi Edukasi --}}
                    <div class="sm:col-span-2">
                        <label for="isi" class="block text-sm font-semibold text-slate-800">
                            Isi Edukasi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="isi"
                                  name="isi"
                                  rows="7"
                                  placeholder="Tuliskan isi edukasi..."
                                  required
                                  class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">{{ old('isi', $edukasi->isi ?? $edukasi->konten ?? $edukasi->content ?? '') }}</textarea>
                        @error('isi')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Edukasi (name="status_aktif") --}}
                    <div class="sm:col-span-2">
                        <label for="status_aktif" class="block text-sm font-semibold text-slate-800">
                            Status Edukasi <span class="text-rose-500">*</span>
                        </label>
                        <select id="status_aktif"
                                name="status_aktif"
                                required
                                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                            <option value="1" {{ $isAktif ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$isAktif ? 'selected' : '' }}>Nonaktif / Draft</option>
                        </select>
                        @error('status_aktif')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Aksi Form --}}
                <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('dinas.edukasi.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection