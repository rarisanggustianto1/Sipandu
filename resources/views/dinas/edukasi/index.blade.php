@extends('layouts.app')

@section('title', '— Kelola Edukasi')

@section('content')
<style>
    /* Hilangkan celah atas bawaan <main> agar navbar mentok paling atas seperti di Dashboard & Puskesmas */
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

    /* Grid Kanan-Kiri (2 Kolom) untuk Pratinjau Materi Edukasi */
    .edukasi-preview-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        .edukasi-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .edukasi-preview-card {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        box-shadow: 0 1px 2px 0 rgba(15, 23, 42, 0.04);
        text-align: left;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .edukasi-preview-card:hover {
        border-color: #0f766e;
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        transform: translateY(-2px);
    }
    @media (min-width: 640px) {
        .edukasi-preview-card {
            flex-direction: row;
        }
    }

    .edukasi-preview-thumb {
        position: relative;
        width: 100%;
        min-height: 175px;
        background-color: #f1f5f9;
        flex-shrink: 0;
    }
    @media (min-width: 640px) {
        .edukasi-preview-thumb {
            width: 195px;
            min-height: 175px;
        }
    }
    .edukasi-preview-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Modal Baca Edukasi */
    .edukasi-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 50;
        display: none;
        align-items: center;
        justify-content: center;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        padding: 1rem;
    }
    .edukasi-modal-backdrop.is-open {
        display: flex;
    }
    .edukasi-modal-box {
        width: 100%;
        max-width: 44rem;
        max-height: 88vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-radius: 1.25rem;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    }
</style>

<div class="pb-10">
    {{-- NAVBAR STATIS --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kelola Edukasi</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola informasi kesehatan untuk seluruh pengguna SIPANDU.</p>
            </div>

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

    {{-- BARIS AKSI: TOMBOL KEMBALI DI KIRI & TAMBAH EDUKASI DI KANAN --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('dinas.dashboard') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('dinas.edukasi.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Edukasi</span>
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABEL DATA EDUKASI --}}
    @php
        $daftarEdukasi = $edukasi ?? $edukasis ?? collect();
    @endphp
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Judul Edukasi</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tanggal Publikasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                    @forelse ($daftarEdukasi as $index => $item)
                        @php
                            $tanggal = $item->tanggal_publikasi ?? $item->published_at ?? $item->created_at ?? null;
                            $statusRaw = $item->status_aktif ?? $item->status ?? ($item->is_active ?? true);
                            $statusLabel = in_array($statusRaw, [true, 1, '1', 'aktif', 'published'], true)
                                ? 'Aktif'
                                : 'Nonaktif';
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-600">
                                {{ method_exists($daftarEdukasi, 'firstItem') ? $daftarEdukasi->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $item->judul ?? $item->title ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $item->kategori ?? $item->category ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-700">
                                {{ $statusLabel }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('dinas.edukasi.edit', $item->id) }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-teal-200 bg-teal-50/50 px-3.5 py-1.5 text-xs font-semibold text-teal-700 transition-colors hover:bg-teal-100">
                                        Edit
                                    </a>
                                    <form action="{{ route('dinas.edukasi.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel edukasi ini?')">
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
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada konten edukasi yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($daftarEdukasi, 'links') && $daftarEdukasi->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $daftarEdukasi->links() }}
            </div>
        @endif
    </div>

    {{-- PRATINJAU MATERI EDUKASI TERBIT DI PORTAL WARGA (KLIK UNTUK BACA ISI LENGKAP) --}}
    <section class="mt-8 border-t border-slate-200/80 pt-7">
        <div class="mb-5">
            <h2 class="text-base font-bold text-slate-900">Pratinjau Materi Edukasi Terbit di Portal Warga</h2>
            <p class="mt-1 text-xs text-slate-500">
                Klik salah satu kartu di bawah untuk membaca isi artikel lengkap seperti yang tampil pada aplikasi warga.
            </p>
        </div>

        <div class="edukasi-preview-grid">
            @forelse ($daftarEdukasi as $item)
                @php
                    $rawGambar = $item->gambar ?? $item->gambar_sampul ?? $item->thumbnail ?? $item->image ?? null;
                    $gambarUrl = '';
                    if ($rawGambar) {
                        $gambarUrl = \Illuminate\Support\Str::startsWith($rawGambar, ['http://', 'https://', '/'])
                            ? $rawGambar
                            : asset('storage/' . ltrim($rawGambar, '/'));
                    }
                    $tanggalPreview = $item->tanggal_publikasi ?? $item->published_at ?? $item->created_at ?? null;
                    $tanggalFormatted = $tanggalPreview ? \Carbon\Carbon::parse($tanggalPreview)->translatedFormat('d M Y') : '-';
                    $kategoriLabel = ucwords(str_replace('_', ' ', (string) ($item->kategori ?? $item->category ?? 'Umum')));
                    $isiLengkap = (string) ($item->isi ?? $item->konten ?? $item->content ?? '');
                    $ringkasan = \Illuminate\Support\Str::limit(strip_tags($isiLengkap), 130);
                    $statusRawCard = $item->status_aktif ?? $item->status ?? ($item->is_active ?? true);
                    $statusCardLabel = in_array($statusRawCard, [true, 1, '1', 'aktif', 'published'], true) ? 'Aktif' : 'Nonaktif';
                    $penulisLabel = $item->dinasKesehatan->nama_dinas ?? auth()->user()->name ?? 'Dinas Kesehatan';
                @endphp

                <div role="button"
                     tabindex="0"
                     onclick="openEdukasiModal(this)"
                     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openEdukasiModal(this);}"
                     data-judul="{{ $item->judul ?? $item->title ?? '-' }}"
                     data-kategori="{{ $kategoriLabel }}"
                     data-tanggal="{{ $tanggalFormatted }}"
                     data-status="{{ $statusCardLabel }}"
                     data-penulis="{{ $penulisLabel }}"
                     data-gambar="{{ $gambarUrl }}"
                     data-isi="{{ $isiLengkap }}"
                     data-edit-url="{{ route('dinas.edukasi.edit', $item->id) }}"
                     class="edukasi-preview-card">
                    {{-- Gambar Sampul di Sisi Kiri Kartu --}}
                    <div class="edukasi-preview-thumb">
                        @if ($gambarUrl)
                            <img src="{{ $gambarUrl }}" alt="{{ $item->judul ?? 'Sampul Edukasi' }}">
                        @else
                            <div class="flex h-full min-h-[175px] w-full flex-col items-center justify-center bg-teal-50/70 px-4 text-center">
                                <span class="text-xs font-semibold text-teal-800">Belum ada gambar sampul</span>
                                <span class="mt-1 text-[11px] text-slate-500">Klik untuk baca isi artikel</span>
                            </div>
                        @endif

                        {{-- Badge Kategori di Pojok Kiri Atas Gambar --}}
                        <span style="position: absolute; top: 0.75rem; left: 0.75rem;"
                              class="rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-teal-800 shadow-sm">
                            {{ $kategoriLabel }}
                        </span>
                    </div>

                    {{-- Detail Artikel di Sisi Kanan Kartu --}}
                    <div class="flex flex-1 flex-col justify-center p-5">
                        <p class="text-xs font-medium text-slate-500">
                            {{ $penulisLabel }} &bull; {{ $tanggalFormatted }}
                        </p>

                        <h3 class="mt-1.5 text-base font-bold leading-snug text-slate-900">
                            {{ $item->judul ?? $item->title ?? '-' }}
                        </h3>

                        <p class="mt-2 text-xs leading-relaxed text-slate-600">
                            {{ $ringkasan ?: 'Belum ada ringkasan isi artikel.' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada artikel edukasi untuk ditampilkan pada pratinjau portal warga.
                </div>
            @endforelse
        </div>
    </section>
</div>

{{-- MODAL BACA ISI EDUKASI LENGKAP --}}
<div id="edukasi-read-modal" class="edukasi-modal-backdrop" onclick="if(event.target === this) closeEdukasiModal()">
    <div class="edukasi-modal-box">
        {{-- Header Modal --}}
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div class="flex flex-wrap items-center gap-2">
                <span id="modal-edu-kategori" class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800"></span>
                <span id="modal-edu-status" class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-xs font-semibold text-slate-600"></span>
            </div>
            <button type="button"
                    onclick="closeEdukasiModal()"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                Tutup
            </button>
        </div>

        {{-- Konten Scrollable --}}
        <div class="overflow-y-auto p-6">
            <div id="modal-edu-gambar-wrap" class="mb-5 hidden overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                <img id="modal-edu-gambar" src="" alt="Sampul Edukasi" class="max-h-72 w-full object-cover">
            </div>

            <p id="modal-edu-meta" class="text-xs font-medium text-slate-500"></p>
            <h3 id="modal-edu-judul" class="mt-1.5 text-xl font-bold leading-snug text-slate-900"></h3>

            <div id="modal-edu-isi" class="mt-4 whitespace-pre-line border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-700"></div>
        </div>

        {{-- Footer Modal --}}
        <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-3.5">
            <button type="button"
                    onclick="closeEdukasiModal()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Tutup
            </button>
            <a id="modal-edu-edit-link"
               href="#"
               class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">
                Edit Artikel
            </a>
        </div>
    </div>
</div>

<script>
    function openEdukasiModal(el) {
        const modal = document.getElementById('edukasi-read-modal');
        const judul = el.getAttribute('data-judul') || '-';
        const kategori = el.getAttribute('data-kategori') || 'Umum';
        const tanggal = el.getAttribute('data-tanggal') || '-';
        const status = el.getAttribute('data-status') || '-';
        const penulis = el.getAttribute('data-penulis') || 'Dinas Kesehatan';
        const gambar = el.getAttribute('data-gambar') || '';
        const isi = el.getAttribute('data-isi') || 'Belum ada isi artikel.';
        const editUrl = el.getAttribute('data-edit-url') || '#';

        document.getElementById('modal-edu-kategori').textContent = kategori;
        document.getElementById('modal-edu-status').textContent = status;
        document.getElementById('modal-edu-meta').textContent = penulis + ' • ' + tanggal;
        document.getElementById('modal-edu-judul').textContent = judul;
        document.getElementById('modal-edu-isi').textContent = isi;
        document.getElementById('modal-edu-edit-link').setAttribute('href', editUrl);

        const gambarWrap = document.getElementById('modal-edu-gambar-wrap');
        const gambarImg = document.getElementById('modal-edu-gambar');
        if (gambar) {
            gambarImg.setAttribute('src', gambar);
            gambarWrap.classList.remove('hidden');
        } else {
            gambarImg.setAttribute('src', '');
            gambarWrap.classList.add('hidden');
        }

        modal.classList.add('is-open');
    }

    function closeEdukasiModal() {
        document.getElementById('edukasi-read-modal').classList.remove('is-open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeEdukasiModal();
        }
    });
</script>
@endsection