@extends('layouts.app')

@section('title', '— Detail Laporan Bulanan')

@section('content')
<style>
    @media (min-width: 1024px) {
        main:has(.dinas-sticky-header) {
            padding-top: 0 !important;
        }
    }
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

@php($summary = $report->data['ringkasan'] ?? [])

<div class="pb-12">
    {{-- HEADER NAVIGASI STATIS --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('dinas.laporan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-700 hover:text-teal-800 transition-colors">
                    ← Kembali ke Laporan Wilayah
                </a>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-900">
                    Laporan {{ \Illuminate\Support\Carbon::createFromDate($report->tahun, $report->bulan, 1)->translatedFormat('F Y') }}
                </h1>
                <p class="mt-0.5 text-xs font-medium text-slate-500">
                    {{ $report->puskesmas->nama_puskesmas }} &middot; Wilayah: {{ $report->puskesmas->kecamatan }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Status: Dikirim
                </span>
                <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600">
                    Dikirim: {{ $report->dikirim_pada?->translatedFormat('d M Y H:i') ?? '—' }}
                </span>
            </div>
        </div>
    </header>

    {{-- KARTU STATISTIK RINGKASAN --}}
    <section class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pertemuan selesai</p>
            <h2 class="mt-2 text-3xl font-black text-slate-900">{{ number_format($summary['jumlah_pertemuan'] ?? 0, 0, ',', '.') }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kunjungan peserta hadir</p>
            <h2 class="mt-2 text-3xl font-black text-teal-700">{{ number_format($summary['peserta_hadir'] ?? 0, 0, ',', '.') }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pemeriksaan</p>
            <h2 class="mt-2 text-3xl font-black text-emerald-700">{{ number_format($summary['pemeriksaan'] ?? 0, 0, ',', '.') }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Petugas hadir</p>
            <h2 class="mt-2 text-3xl font-black text-slate-800">{{ number_format($summary['petugas_hadir'] ?? 0, 0, ',', '.') }}</h2>
        </div>
    </section>

    {{-- CATATAN PUSKESMAS --}}
    @if ($report->catatan)
        <div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Catatan Puskesmas</h3>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700 font-medium">{{ $report->catatan }}</p>
        </div>
    @endif

    {{-- HEADING SECTION RINCIAN --}}
    <div class="mb-4">
        <h2 class="text-lg font-bold text-slate-900">Rincian per Posyandu</h2>
        <p class="text-xs text-slate-500 mt-0.5">Daftar kegiatan, kehadiran warga per kegiatan, hasil tes kesehatan, serta petugas lapangan.</p>
    </div>

    @if (isset($meetings) && $meetings->isNotEmpty())
        <div class="space-y-6">
            @foreach ($meetings as $meeting)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs space-y-5">
                    {{-- Header Rincian Kegiatan --}}
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-teal-50 border border-teal-200 px-3 py-1 text-xs font-bold text-teal-800">
                                    {{ $meeting->posyandu->nama_posyandu ?? 'Posyandu' }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                    {{ $meeting->jenis_kegiatan }}
                                </span>
                            </div>
                            <h3 class="mt-2.5 text-lg font-black text-slate-900">{{ $meeting->nama_kegiatan }}</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $meeting->tanggal_kegiatan?->translatedFormat('l, d F Y') }} &middot; 
                                {{ $meeting->waktu_mulai ? substr((string)$meeting->waktu_mulai, 0, 5) : '-' }} &middot; 
                                Lokasi: {{ $meeting->lokasi ?? 'Balai Posyandu' }}
                            </p>
                        </div>
                        <div class="flex gap-4 rounded-xl bg-slate-50 border border-slate-100 p-3 text-right text-xs">
                            <div>
                                <span class="block text-slate-400 text-[10px] uppercase font-bold">Peserta Hadir</span>
                                <strong class="text-sm font-black text-slate-800">{{ $meeting->peserta->where('pivot.status_kehadiran', 'hadir')->count() }}</strong>
                            </div>
                            <div class="border-l border-slate-200 pl-4">
                                <span class="block text-slate-400 text-[10px] uppercase font-bold">Pemeriksaan</span>
                                <strong class="text-sm font-black text-emerald-700">{{ $meeting->pemeriksaans->count() }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Grid Dua Kolom: Absensi Peserta & Hasil Pemeriksaan --}}
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                        {{-- 1. Daftar Peserta & Absensi --}}
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Daftar Peserta &amp; Absensi</h4>
                                <span class="text-[11px] font-semibold text-slate-500">{{ $meeting->peserta->count() }} orang tercatat</span>
                            </div>
                            <div class="max-h-64 overflow-y-auto space-y-2 pr-1">
                                @forelse ($meeting->peserta as $p)
                                    @php($isHadir = $p->pivot->status_kehadiran === 'hadir')
                                    <div class="flex items-center justify-between gap-3 rounded-xl bg-white p-3 border border-slate-100 shadow-2xs">
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $p->nama }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $p->label_kategori }} &middot; NIK: {{ $p->nik ?? '-' }}</p>
                                        </div>
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $isHadir ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $isHadir ? 'Hadir' : 'Tidak Hadir' }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-400">Belum ada absensi peserta pada kegiatan ini.</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- 2. Hasil Pemeriksaan Kesehatan --}}
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Hasil Pemeriksaan Kesehatan</h4>
                                <span class="text-[11px] font-semibold text-slate-500">{{ $meeting->pemeriksaans->count() }} pemeriksaan</span>
                            </div>
                            <div class="max-h-64 overflow-y-auto space-y-2 pr-1">
                                @forelse ($meeting->pemeriksaans as $periksa)
                                    <div class="rounded-xl bg-white p-3 border border-slate-100 shadow-2xs text-xs space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <p class="font-bold text-slate-900">{{ $periksa->peserta->nama ?? 'Peserta' }}</p>
                                            <span class="rounded-md bg-teal-50 px-2 py-0.5 text-[10px] font-bold text-teal-800">
                                                {{ $periksa->peserta->label_kategori ?? '-' }}
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-600 bg-slate-50 rounded-lg p-2">
                                            @if ($periksa->balita)
                                                <span>BB: <strong>{{ $periksa->balita->berat_badan ?? '-' }} kg</strong></span> &middot; 
                                                <span>TB: <strong>{{ $periksa->balita->tinggi_badan ?? '-' }} cm</strong></span> &middot; 
                                                <span>Gizi: <strong>{{ $periksa->balita->catatan_gizi ?? 'Baik' }}</strong></span>
                                            @elseif ($periksa->bumil)
                                                <span>Usia: <strong>{{ $periksa->bumil->usia_kehamilan ?? '-' }} mgg</strong></span> &middot; 
                                                <span>TD: <strong>{{ $periksa->bumil->tekanan_darah ?? '-' }}</strong></span> &middot; 
                                                <span>BB: <strong>{{ $periksa->bumil->berat_badan ?? '-' }} kg</strong></span>
                                            @elseif ($periksa->lansia)
                                                <span>TD: <strong>{{ $periksa->lansia->tekanan_darah ?? '-' }}</strong></span> &middot; 
                                                <span>Gula: <strong>{{ $periksa->lansia->gula_darah ?? '-' }}</strong></span> &middot; 
                                                <span>BB: <strong>{{ $periksa->lansia->berat_badan ?? '-' }} kg</strong></span>
                                            @else
                                                <span>{{ $periksa->keluhan ? 'Keluhan: '.$periksa->keluhan : 'Kondisi umum baik' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-400">Belum ada pemeriksaan kesehatan yang dicatat.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Footer: Petugas Hadir & Catatan Kader --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-4 border-t border-slate-100 text-xs">
                        <div>
                            <span class="font-bold text-slate-700">Petugas / Kader Lapangan:</span>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                @forelse ($meeting->petugas as $petugas)
                                    <span class="inline-flex items-center rounded-lg bg-teal-50 border border-teal-100 px-2.5 py-1 text-[11px] font-semibold text-teal-800">
                                        {{ $petugas->name }}
                                    </span>
                                @empty
                                    <span class="text-slate-400 italic">Tidak ada petugas terabsen</span>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <span class="font-bold text-slate-700">Catatan Lapangan dari Kader:</span>
                            <p class="mt-1 text-slate-600 italic bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                                {{ $meeting->catatan_laporan ?: 'Tidak ada catatan tambahan dari kader.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-400">
            Tidak ada pertemuan selesai pada periode ini.
        </div>
    @endif
</div>
@endsection
