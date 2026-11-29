<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6">
        <header class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <a href="{{ route('peserta.data.show', $peserta) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-800 hover:text-teal-950">
                    ← Kembali ke rekam medis
                </a>
                <h1 class="mt-2 text-2xl font-black text-slate-800">Ubah Identitas Anggota Keluarga</h1>
                <p class="mt-1 text-sm text-slate-500">Perbaiki nama, NIK, tanggal lahir, atau kategori anggota keluarga Anda.</p>
            </div>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="font-bold">Periksa kembali data yang diisi:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('peserta.data.update', $peserta) }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="nik" class="mb-1 block text-sm font-semibold text-slate-700">NIK (16 Digit) *</label>
                <input type="text" id="nik" name="nik" maxlength="16" required value="{{ old('nik', $peserta->nik) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>

            <div>
                <label for="nama" class="mb-1 block text-sm font-semibold text-slate-700">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" required value="{{ old('nama', $peserta->nama) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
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
            </div>

            <div>
                <label for="kategori" class="mb-1 block text-sm font-semibold text-slate-700">Kategori Sasaran *</label>
                <select id="kategori" name="kategori" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                    <option value="balita" @selected(old('kategori', $peserta->kategori) === 'balita')>Bayi / Balita</option>
                    <option value="ibu_hamil" @selected(old('kategori', $peserta->kategori) === 'ibu_hamil')>Ibu Hamil</option>
                    <option value="lansia" @selected(old('kategori', $peserta->kategori) === 'lansia')>Lansia</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <a href="{{ route('peserta.data.show', $peserta) }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
