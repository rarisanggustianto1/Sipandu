@extends('layouts.app')

@section('title', isset($imunisasi) ? '— Edit Imunisasi' : '— Tambah Imunisasi')

@section('content')
@php
    $isEdit = isset($imunisasi);
    $currentStatus = strtolower(old('status', $imunisasi->status ?? 'terjadwal'));
    $isAlreadyCompleted = $isEdit && strtolower($imunisasi->status) === 'selesai';
    $defaultJadwal = old('tanggal_jadwal', isset($imunisasi->tanggal_jadwal) ? \Carbon\Carbon::parse($imunisasi->tanggal_jadwal)->format('Y-m-d') : now()->format('Y-m-d'));
    $defaultPemberian = old('tanggal_pemberian', isset($imunisasi->tanggal_pemberian) ? \Carbon\Carbon::parse($imunisasi->tanggal_pemberian)->format('Y-m-d') : '');
@endphp

<div class="mx-auto max-w-4xl pb-8">
    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $isEdit ? 'Edit Imunisasi' : 'Tambah Imunisasi' }}</h1>
                <p class="mt-1 text-sm text-slate-500">Catat jadwal dan riwayat imunisasi peserta.</p>
            </div>
            <a href="{{ route('puskesmas.imunisasi.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">Kembali</a>
        </div>

        <form action="{{ $isEdit ? route('puskesmas.imunisasi.update', $imunisasi) : route('puskesmas.imunisasi.store') }}"
              method="POST"
              id="form-imunisasi"
              class="space-y-5">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- Peserta --}}
    <div>
        <label for="peserta_id" class="block text-sm font-medium text-slate-700 mb-1">Peserta</label>
        <select name="peserta_id" id="peserta_id" required
                class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
            <option value="">-- Pilih Peserta --</option>
            @foreach($pesertas as $peserta)
                <option value="{{ $peserta->id }}"
                    @selected(old('peserta_id', $imunisasi->peserta_id ?? '') == $peserta->id)>
                    {{ $peserta->nama }} ({{ $peserta->keluarga?->posyandu?->nama_posyandu ?? '-' }})
                </option>
            @endforeach
        </select>
        @error('peserta_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Jenis Imunisasi --}}
    <div>
        <label for="jenis_imunisasi" class="block text-sm font-medium text-slate-700 mb-1">Jenis Imunisasi</label>
        <input type="text" name="jenis_imunisasi" id="jenis_imunisasi" required
               value="{{ old('jenis_imunisasi', $imunisasi->jenis_imunisasi ?? '') }}"
               placeholder="Contoh: BCG, Polio 1, DPT-HB-Hib 1"
               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
        @error('jenis_imunisasi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Tanggal Jadwal --}}
        <div>
            <label for="tanggal_jadwal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Jadwal</label>
            <input type="date" name="tanggal_jadwal" id="tanggal_jadwal" required
                   value="{{ $defaultJadwal }}"
                   class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
            <p id="past-date-hint" class="hidden mt-1 text-xs text-amber-600">
                Tanggal jadwal sudah lampau. Status otomatis disesuaikan ke Selesai / Terlewat.
            </p>
            @error('tanggal_jadwal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" id="status" required
                    data-locked-completed="{{ $isAlreadyCompleted ? '1' : '0' }}"
                    class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                <option value="terjadwal" @selected($currentStatus === 'terjadwal')>Terjadwal</option>
                <option value="selesai" @selected($currentStatus === 'selesai')>Selesai</option>
                <option value="terlewat" @selected($currentStatus === 'terlewat')>Terlewat</option>
            </select>
            @if($isAlreadyCompleted)
                <p class="mt-1 text-xs text-slate-500">
                    Status sudah Selesai dan tidak dapat dikembalikan ke Terjadwal.
                </p>
            @endif
            @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Tanggal Pemberian --}}
    <div id="wrapper-tanggal-pemberian">
        <label for="tanggal_pemberian" class="block text-sm font-medium text-slate-700 mb-1">
            Tanggal Pemberian <span id="label-wajib-pemberian" class="text-red-500 hidden">*</span>
        </label>
        <input type="date" name="tanggal_pemberian" id="tanggal_pemberian"
               max="{{ now()->format('Y-m-d') }}"
               value="{{ $defaultPemberian }}"
               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
        @error('tanggal_pemberian') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Catatan --}}
    <div>
        <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
        <textarea name="catatan" id="catatan" rows="3"
                  class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('catatan', $imunisasi->catatan ?? '') }}</textarea>
        @error('catatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
        <a href="{{ route('puskesmas.imunisasi.index') }}"
           class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">
            Batal
        </a>
        <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-teal-700 rounded-lg hover:bg-teal-800">
            Simpan
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jadwalInput = document.getElementById('tanggal_jadwal');
    const statusSelect = document.getElementById('status');
    const optionTerjadwal = statusSelect.querySelector('option[value="terjadwal"]');
    const pemberianWrapper = document.getElementById('wrapper-tanggal-pemberian');
    const pemberianInput = document.getElementById('tanggal_pemberian');
    const wajibStar = document.getElementById('label-wajib-pemberian');
    const pastDateHint = document.getElementById('past-date-hint');
    const isLockedCompleted = statusSelect.dataset.lockedCompleted === '1';

    function getTodayLocal() {
        const now = new Date();
        const offset = now.getTimezoneOffset() * 60000;
        return new Date(now.getTime() - offset).toISOString().split('T')[0];
    }

    function syncImunisasiRules() {
        const today = getTodayLocal();
        const selectedJadwal = jadwalInput.value;
        const isPast = selectedJadwal && selectedJadwal < today;

        // 1. Kunci opsi 'Terjadwal' jika tanggal lampau atau data sudah pernah 'Selesai'
        if (isPast || isLockedCompleted) {
            optionTerjadwal.disabled = true;
            if (statusSelect.value === 'terjadwal') {
                statusSelect.value = 'selesai';
            }
        } else {
            optionTerjadwal.disabled = false;
        }

        pastDateHint.classList.toggle('hidden', !isPast);

        // 2. Kelola input tanggal_pemberian berdasarkan status
        if (statusSelect.value === 'selesai') {
            pemberianWrapper.classList.remove('opacity-60');
            pemberianInput.disabled = false;
            pemberianInput.required = true;
            wajibStar.classList.remove('hidden');
            if (!pemberianInput.value) {
                pemberianInput.value = selectedJadwal && selectedJadwal <= today ? selectedJadwal : today;
            }
        } else {
            pemberianWrapper.classList.add('opacity-60');
            pemberianInput.required = false;
            pemberianInput.value = '';
            pemberianInput.disabled = true;
            wajibStar.classList.add('hidden');
        }
    }

    jadwalInput.addEventListener('change', syncImunisasiRules);
    statusSelect.addEventListener('change', syncImunisasiRules);

    // Jalankan saat halaman pertama kali dimuat
    syncImunisasiRules();
});
</script>
    </section>
</div>
@endsection