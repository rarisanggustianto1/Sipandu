@extends('layouts.app')

@section('title', '— Tambah Edukasi')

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

    /* Kembalikan tombol Choose File default bawaan browser */
    input[type="file"]::file-selector-button {
        all: revert;
        margin-right: 0.75rem;
        cursor: pointer;
    }

    /* Kotak dropzone abu-abu lembut untuk Import PDF */
    .pdf-dropzone {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin-top: 0.625rem;
        padding: 3rem 1.5rem;
        background-color: #f1f5f9;
        border: 2px dashed #cbd5e1;
        border-radius: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .pdf-dropzone:hover {
        background-color: #e2e8f0;
        border-color: #0f766e;
    }
</style>

<div class="pb-10">
    {{-- NAVBAR STATIS --}}
    <header class="dinas-sticky-header py-5 pl-16 pr-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Edukasi</h1>
                <p class="mt-1 text-sm text-slate-500">Buat artikel kesehatan secara manual atau import dari PDF.</p>
            </div>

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

    {{-- TOMBOL KEMBALI DI KIRI BAWAH NAVBAR --}}
    <div class="mb-6 flex items-center justify-start">
        <a href="{{ route('dinas.edukasi.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900">
            Kembali ke Daftar Edukasi
        </a>
    </div>

    {{-- KONTEN UTAMA CARD FORM --}}
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">

            {{-- TAB SWITCHER: INPUT MANUAL & IMPORT PDF --}}
            <div class="mb-7 grid grid-cols-2 gap-2 rounded-full bg-slate-100 p-1.5">
                <button type="button"
                        id="btn-tab-manual"
                        onclick="switchEdukasiTab('manual')"
                        class="rounded-full bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all">
                    Input Manual
                </button>
                <button type="button"
                        id="btn-tab-pdf"
                        onclick="switchEdukasiTab('pdf')"
                        class="rounded-full px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all hover:text-slate-900">
                    Import PDF
                </button>
            </div>

            {{-- PANEL 1: FORM INPUT MANUAL --}}
            <div id="panel-tab-manual">
                <form action="{{ route('dinas.edukasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Judul Artikel --}}
                        <div class="sm:col-span-2">
                            <label for="judul" class="block text-sm font-semibold text-slate-800">
                                Judul Artikel <span class="text-rose-500">*</span>
                            </label>
                            <input type="text"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul') }}"
                                   placeholder="Masukkan judul artikel"
                                   required
                                   class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                            @error('judul')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kategori (Value disesuaikan dengan validasi backend) --}}
                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-slate-800">
                                Kategori <span class="text-rose-500">*</span>
                            </label>
                            <select id="kategori"
                                    name="kategori"
                                    required
                                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                                <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih kategori</option>
                                <option value="balita" {{ old('kategori') === 'balita' ? 'selected' : '' }}>Balita</option>
                                <option value="ibu_hamil" {{ old('kategori') === 'ibu_hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                                <option value="ibu_menyusui" {{ old('kategori') === 'ibu_menyusui' ? 'selected' : '' }}>Ibu Menyusui</option>
                                <option value="gizi" {{ old('kategori') === 'gizi' ? 'selected' : '' }}>Gizi &amp; MPASI</option>
                                <option value="imunisasi" {{ old('kategori') === 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                                <option value="lansia" {{ old('kategori') === 'lansia' ? 'selected' : '' }}>Lansia</option>
                                <option value="umum" {{ old('kategori') === 'umum' ? 'selected' : '' }}>Kesehatan Umum</option>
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
                                   value="{{ old('tanggal_publikasi', now()->format('Y-m-d')) }}"
                                   required
                                   class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                            @error('tanggal_publikasi')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Gambar Sampul --}}
                        <div class="sm:col-span-2">
                            <label for="gambar" class="block text-sm font-semibold text-slate-800">
                                Gambar Sampul
                            </label>
                            <input type="file"
                                   id="gambar"
                                   name="gambar"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-teal-600 focus:outline-none">
                            <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WebP. Maksimal 5 MB.</p>
                            @error('gambar')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Isi Artikel --}}
                        <div class="sm:col-span-2">
                            <label for="isi" class="block text-sm font-semibold text-slate-800">
                                Isi Artikel <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="isi"
                                      name="isi"
                                      rows="7"
                                      placeholder="Tuliskan isi artikel..."
                                      required
                                      class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 placeholder-slate-400 transition-colors focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">{{ old('isi') }}</textarea>
                            @error('isi')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status Artikel (name="status_aktif", 0 = Draft, 1 = Publikasikan) --}}
                        <div class="sm:col-span-2">
                            <span class="block text-sm font-semibold text-slate-800">Status Artikel <span class="text-rose-500">*</span></span>
                            <div class="mt-2.5 flex flex-wrap items-center gap-6">
                                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                                    <input type="radio"
                                           name="status_aktif"
                                           value="0"
                                           {{ (string) old('status_aktif', '0') === '0' ? 'checked' : '' }}
                                           class="h-4 w-4 border-slate-300 text-teal-700 focus:ring-teal-600">
                                    <span>Draft</span>
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                                    <input type="radio"
                                           name="status_aktif"
                                           value="1"
                                           {{ (string) old('status_aktif') === '1' ? 'checked' : '' }}
                                           class="h-4 w-4 border-slate-300 text-teal-700 focus:ring-teal-600">
                                    <span>Publikasikan</span>
                                </label>
                            </div>
                            @error('status_aktif')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="border-t border-slate-100 pt-6">
                        <button type="submit"
                                class="w-full rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                            Simpan Artikel
                        </button>
                    </div>
                </form>
            </div>

            {{-- PANEL 2: FORM IMPORT PDF --}}
            <div id="panel-tab-pdf" class="hidden">
                <form action="{{ Route::has('dinas.edukasi.import') ? route('dinas.edukasi.import') : route('dinas.edukasi.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf
                    <input type="hidden" name="import_mode" value="pdf">

                    <div>
                        <label for="file_pdf" class="block text-sm font-semibold text-slate-800">
                            Import Dokumen PDF
                        </label>

                        <label for="file_pdf" class="pdf-dropzone">
                            <span class="text-sm font-bold text-slate-800" id="pdf-filename-label">Pilih file PDF</span>
                            <span class="mt-1 text-xs text-slate-500">Teks PDF akan diubah menjadi draf artikel</span>
                            <input type="file"
                                   id="file_pdf"
                                   name="file_pdf"
                                   accept=".pdf,application/pdf"
                                   required
                                   onchange="updatePdfFilename(this)"
                                   class="sr-only">
                        </label>
                        @error('file_pdf')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white px-5 py-4">
                        <p class="text-sm font-bold text-teal-700">Setelah PDF diimpor</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Judul dan isi artikel dapat diperiksa serta diedit. Gambar sampul juga bisa ditambahkan sebelum publikasi.
                        </p>
                    </div>

                    <div class="border-t border-slate-100 pt-6">
                        <button type="submit"
                                class="w-full rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-800">
                            Import dan Edit Artikel
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function switchEdukasiTab(tab) {
        const btnManual = document.getElementById('btn-tab-manual');
        const btnPdf = document.getElementById('btn-tab-pdf');
        const panelManual = document.getElementById('panel-tab-manual');
        const panelPdf = document.getElementById('panel-tab-pdf');

        if (tab === 'pdf') {
            panelManual.classList.add('hidden');
            panelPdf.classList.remove('hidden');

            btnPdf.className = 'rounded-full bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all';
            btnManual.className = 'rounded-full px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all hover:text-slate-900';
        } else {
            panelPdf.classList.add('hidden');
            panelManual.classList.remove('hidden');

            btnManual.className = 'rounded-full bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all';
            btnPdf.className = 'rounded-full px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all hover:text-slate-900';
        }
    }

    function updatePdfFilename(input) {
        const label = document.getElementById('pdf-filename-label');
        if (input.files && input.files.length > 0) {
            label.textContent = input.files[0].name;
            label.classList.add('text-teal-700');
        } else {
            label.textContent = 'Pilih file PDF';
            label.classList.remove('text-teal-700');
        }
    }
</script>
@endsection