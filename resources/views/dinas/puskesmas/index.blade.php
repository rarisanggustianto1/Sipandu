@extends('layouts.app')

@section('title', '— Data Puskesmas')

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

<div class="pb-8">
    {{-- NAVBAR STATIS (SAMA PERSIS SEPERTI DASHBOARD) --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Puskesmas</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola data Puskesmas yang terdaftar.</p>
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

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('dinas.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
            <span>Kembali</span>
        </a>

        <a href="{{ route('dinas.puskesmas.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Puskesmas</span>
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES (JIKA ADA) --}}
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABEL DATA PUSKESMAS --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Puskesmas</th>
                        <th class="px-6 py-4">Kecamatan</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Telepon</th>
                        <th class="px-6 py-4">Dinas Kesehatan</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                    @forelse ($puskesmas as $index => $item)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-600">
                                {{ method_exists($puskesmas, 'firstItem') ? $puskesmas->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $item->nama_puskesmas ?? $item->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->kecamatan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->alamat ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $item->telepon ?? $item->no_telp ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->dinasKesehatan->nama_dinas ?? $item->dinas->nama ?? auth()->user()->name ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('dinas.puskesmas.edit', $item->id) }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-teal-200 bg-teal-50/50 px-3.5 py-1.5 text-xs font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                        Edit
                                    </a>
                                    <form action="{{ route('dinas.puskesmas.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data Puskesmas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50/60 px-3.5 py-1.5 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada data Puskesmas yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($puskesmas, 'links') && $puskesmas->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $puskesmas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection