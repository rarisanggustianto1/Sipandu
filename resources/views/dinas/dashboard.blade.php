@extends('layouts.app')

@section('title', '— Dashboard Dinas Kesehatan')

@section('content')
<style>
    /* Grid 2 kolom untuk Menu Pengelolaan */
    .dinas-menu-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        .dinas-menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<div class="space-y-8 pb-8">
    <header class="flex flex-col justify-between gap-4 rounded-3xl bg-gradient-to-r from-teal-900 to-emerald-700 p-6 text-white sm:flex-row sm:items-center">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-teal-100">{{ auth()->user()->dinasKesehatan?->nama_dinas ?? 'Dinas Kesehatan' }}</p>
                <h1 class="mt-1 text-2xl font-black">Dashboard</h1>
                <p class="mt-2 text-sm text-teal-50">Halo, {{ auth()->user()->name }}. Ringkasan pemantauan Puskesmas dan Posyandu.</p>
                @if (auth()->user()->dinasKesehatan?->alamat)
                    <p class="mt-1 text-sm text-teal-100">{{ auth()->user()->dinasKesehatan->alamat }}</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    Sinkronisasi Real-Time
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    <svg class="h-3.5 w-3.5 text-teal-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>
        </div>
    </header>

    <div class="space-y-8">
        {{-- 1. KARTU STATISTIK (4 KOLOM SEJAJAR — DESAIN BERSIH SEPERTI AWAL) --}}
        <section aria-label="Ringkasan Statistik">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Puskesmas</p>
                    <p class="mt-2 text-3xl font-black text-slate-800">{{ $totalPuskesmas ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Posyandu</p>
                    <p class="mt-2 text-3xl font-black text-slate-800">{{ $totalPosyandu ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Keluarga</p>
                    <p class="mt-2 text-3xl font-black text-slate-800">{{ $totalKeluarga ?? 0 }}</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Peserta</p>
                    <p class="mt-2 text-3xl font-black text-slate-800">{{ $totalPeserta ?? 0 }}</p>
                </div>
            </div>
        </section>

        {{-- 2. MENU PENGELOLAAN --}}
        <section aria-labelledby="heading-menu-pengelolaan">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-teal-700"></span>
                    <h2 id="heading-menu-pengelolaan" class="text-lg font-bold tracking-tight text-slate-900">Menu Pengelolaan</h2>
                </div>
                <span class="text-xs font-medium text-slate-400">Akses Cepat Pengaturan Tingkat Dinas</span>
            </div>

            <div class="dinas-menu-grid">
                {{-- Card Kelola Puskesmas --}}
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div>
                        <div class="flex items-center gap-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Kelola Puskesmas</h3>
                                <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wider text-teal-700">Manajemen Fasilitas Tingkat 1</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            Mengelola data Puskesmas yang terdaftar, mulai dari menambahkan, melihat, mengedit, hingga menghapus data Puskesmas.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                        <span class="text-xs font-medium text-slate-500">
                            {{ $totalPuskesmas ?? 0 }} Puskesmas Terdaftar
                        </span>
                        <a href="{{ route('dinas.puskesmas.index') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                            Kelola Puskesmas
                        </a>
                    </div>
                </div>

                {{-- Card Kelola Edukasi --}}
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div>
                        <div class="flex items-center gap-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Kelola Edukasi</h3>
                                <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wider text-teal-700">Pustaka Literasi Kesehatan</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            Mengelola artikel dan informasi kesehatan yang dapat diakses oleh pengguna SIPANDU dari berbagai daerah.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                        <span class="text-xs font-medium text-slate-500">
                            Artikel &amp; Panduan Kesehatan
                        </span>
                        <a href="{{ route('dinas.edukasi.index') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                            Kelola Edukasi
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. DAFTAR PUSKESMAS INDUK TERDAFTAR (Otomatis tampil jika data dikirim controller) --}}
        @php
            $daftarPuskesmas = $puskesmasList ?? $puskesmas ?? collect();
        @endphp
        @if ($daftarPuskesmas->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Puskesmas Induk Terdaftar</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Status pelaporan perkembangan balita dan keaktifan pos.</p>
                    </div>
                    <a href="{{ route('dinas.puskesmas.index') }}"
                       class="inline-flex items-center gap-1 text-xs font-semibold text-teal-700 transition-colors hover:text-teal-800">
                        <span>Lihat Detail</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Nama Puskesmas</th>
                                <th class="px-6 py-3.5">Wilayah</th>
                                <th class="px-6 py-3.5">Binaan Posyandu</th>
                                <th class="px-6 py-3.5">Status Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($daftarPuskesmas as $item)
                                <tr class="transition-colors hover:bg-slate-50/80">
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        {{ $item->nama_puskesmas ?? $item->name }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $item->kecamatan ?? $item->alamat ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-700">
                                        {{ $item->posyandus_count ?? ($item->posyandus?->count() ?? 0) }} Posyandu
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Terintegrasi
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</div>
@endsection