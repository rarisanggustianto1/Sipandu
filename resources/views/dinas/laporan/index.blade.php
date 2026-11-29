@extends('layouts.app')

@section('title', '— Laporan Kesehatan Wilayah')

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

@php
    $daftarLaporan = $laporans ?? $laporan ?? collect();
    $daftarPuskesmas = $puskesmasList ?? $puskesmas ?? collect();
    $hitungTotalLaporan = $totalLaporan ?? (method_exists($daftarLaporan, 'total') ? $daftarLaporan->total() : $daftarLaporan->count());
    $hitungPuskesmasTerlibat = $puskesmasTerlibat ?? $daftarLaporan->pluck('puskesmas_id')->filter()->unique()->count();
@endphp

<div class="pb-10">
    {{-- NAVBAR STATIS --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Laporan Kesehatan Wilayah</h1>
                <p class="mt-1 text-sm text-slate-500">Rekap bulanan kegiatan Posyandu yang telah dikirim oleh Puskesmas di wilayah Anda.</p>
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

    {{-- TOMBOL KEMBALI DI KIRI BAWAH NAVBAR (TANPA IKON PANAH) --}}
    <div class="mb-6 flex items-center justify-start">
        <a href="{{ route('dinas.dashboard') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
            Kembali ke Dashboard
        </a>
    </div>

    {{-- CARD FILTER LAPORAN --}}
    <div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-base font-bold text-slate-900">Filter Laporan</h2>

        <form action="{{ url()->current() }}" method="GET">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                {{-- Filter Puskesmas --}}
                <div>
                    <label for="puskesmas_id" class="block text-sm font-semibold text-slate-700">Puskesmas</label>
                    <select id="puskesmas_id"
                            name="puskesmas_id"
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                        <option value="">Semua Puskesmas</option>
                        @foreach ($daftarPuskesmas as $pkm)
                            <option value="{{ $pkm->id }}" {{ (string) request('puskesmas_id') === (string) $pkm->id ? 'selected' : '' }}>
                                {{ $pkm->nama_puskesmas ?? $pkm->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Bulan --}}
                <div>
                    <label for="bulan" class="block text-sm font-semibold text-slate-700">Bulan</label>
                    <select id="bulan"
                            name="bulan"
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                        <option value="">Semua Bulan</option>
                        @php
                            $namaBulan = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                            ];
                        @endphp
                        @foreach ($namaBulan as $angkaBulan => $labelBulan)
                            <option value="{{ $angkaBulan }}" {{ (string) request('bulan') === (string) $angkaBulan ? 'selected' : '' }}>
                                {{ $labelBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tahun --}}
                <div>
                    <label for="tahun" class="block text-sm font-semibold text-slate-700">Tahun</label>
                    <input type="number"
                           id="tahun"
                           name="tahun"
                           value="{{ request('tahun') }}"
                           placeholder="Contoh: {{ now()->year }}"
                           min="2020"
                           max="2099"
                           class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                    Terapkan Filter
                </button>
                <a href="{{ url()->current() }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- KARTU RINGKASAN STATISTIK --}}
    <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Laporan</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $hitungTotalLaporan }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Puskesmas Terlibat</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $hitungPuskesmasTerlibat }}</p>
        </div>
    </div>

    {{-- CARD TABEL DAFTAR LAPORAN BULANAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Daftar Laporan Bulanan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">No.</th>
                        <th class="px-5 py-3.5">Periode</th>
                        <th class="px-5 py-3.5">Puskesmas</th>
                        <th class="px-5 py-3.5">Pertemuan</th>
                        <th class="px-5 py-3.5">Peserta Hadir</th>
                        <th class="px-5 py-3.5">Pemeriksaan</th>
                        <th class="px-5 py-3.5">Dikirim</th>
                        @if ($daftarLaporan->isNotEmpty())
                            <th class="px-5 py-3.5">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                    @forelse ($daftarLaporan as $index => $item)
                        @php
                            $periodeTeks = $item->periode ?? null;
                            if (!$periodeTeks && isset($item->bulan, $item->tahun)) {
                                $periodeTeks = ($namaBulan[(int) $item->bulan] ?? $item->bulan) . ' ' . $item->tahun;
                            }
                            $dikirimAt = $item->dikirim_pada ?? $item->submitted_at ?? $item->created_at ?? null;
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-600">
                                {{ method_exists($daftarLaporan, 'firstItem') ? $daftarLaporan->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900">
                                {{ $periodeTeks ?: '-' }}
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                {{ $item->puskesmas->nama_puskesmas ?? $item->puskesmas->name ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->jumlah_pertemuan ?? $item->pertemuan ?? data_get($item->data, 'ringkasan.jumlah_pertemuan', 0) }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->jumlah_peserta ?? $item->peserta_hadir ?? data_get($item->data, 'ringkasan.peserta_hadir', 0) }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->jumlah_pemeriksaan ?? $item->pemeriksaan ?? data_get($item->data, 'ringkasan.pemeriksaan', 0) }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $dikirimAt ? \Carbon\Carbon::parse($dikirimAt)->format('d-m-Y') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                @if (\Illuminate\Support\Facades\Route::has('dinas.laporan.show'))
                                    <a href="{{ route('dinas.laporan.show', $item->id) }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-teal-200 bg-teal-50/50 px-3.5 py-1.5 text-xs font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada laporan terkirim pada filter tersebut.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($daftarLaporan, 'links') && $daftarLaporan->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $daftarLaporan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection