<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <a href="{{ route('kader.peserta.show', $peserta) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-800 hover:text-teal-950">
                    ← Kembali ke detail peserta
                </a>
                <h1 class="mt-2 text-2xl font-black text-slate-900">Ubah Identitas Peserta</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui data identitas kependudukan dan status peninjauan posyandu.</p>
            </div>
        </header>

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="font-bold">Terdapat kesalahan pengisian data:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('kader.peserta.update', $peserta) }}" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nik" class="mb-1 block text-sm font-semibold text-slate-700">NIK (Nomor Induk Kependudukan) *</label>
                    <input type="text" id="nik" name="nik" maxlength="16" required value="{{ old('nik', $peserta->nik) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600">
                </div>

                <div class="sm:col-span-2">
                    <label for="nama" class="mb-1 block text-sm font-semibold text-slate-700">Nama Lengkap Peserta *</label>
                    <input type="text" id="nama" name="nama" required value="{{ old('nama', $peserta->nama) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600">
                </div>

                <div>
                    <label for="jenis_kelamin" class="mb-1 block text-sm font-semibold text-slate-700">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                        <option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'P')>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal_lahir" class="mb-1 block text-sm font-semibold text-slate-700">Tanggal Lahir *</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="{{ now()->toDateString() }}" required value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="kategori" class="mb-1 block text-sm font-semibold text-slate-700">Kategori Sasaran *</label>
                    <select id="kategori" name="kategori" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                        <option value="balita" @selected(old('kategori', $peserta->kategori) === 'balita')>Bayi / Balita</option>
                        <option value="ibu_hamil" @selected(old('kategori', $peserta->kategori) === 'ibu_hamil')>Ibu Hamil</option>
                        <option value="lansia" @selected(old('kategori', $peserta->kategori) === 'lansia')>Lansia</option>
                    </select>
                </div>
            </div>

            {{-- Pengaturan Status Peninjauan Posyandu --}}
            <div class="border-t border-slate-100 pt-5 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Status Peninjauan Posyandu</h3>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="status_aktif" value="0">
                        <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $peserta->status_aktif ?? true)) class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                        <span class="text-sm font-bold text-slate-800">Peserta Aktif Dalam Peninjauan Posyandu</span>
                    </label>
                    <p class="text-xs text-slate-500">
                        Hilangkan centang jika peserta sudah tidak perlu dipantau lagi (misal: anak sudah melewati usia balita / lulus peninjauan, keluarga pindah domisili, atau ibu sudah melahirkan).
                    </p>
                    <div>
                        <label for="alasan_nonaktif" class="block text-xs font-semibold text-slate-700 mb-1">Alasan Penonaktifan (opsional jika dinonaktifkan):</label>
                        <input type="text" id="alasan_nonaktif" name="alasan_nonaktif" value="{{ old('alasan_nonaktif', $peserta->alasan_nonaktif) }}" placeholder="Contoh: Usia sudah melebihi balita / lulus posyandu" class="w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('kader.peserta.show', $peserta) }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
