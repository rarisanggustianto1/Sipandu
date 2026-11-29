<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('kader.pemeriksaan.show', $pemeriksaan) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-800 hover:text-teal-950">
                    <span aria-hidden="true">←</span> Kembali ke detail pemeriksaan
                </a>
                <h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Ubah Data Pemeriksaan</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Perbaiki hasil pengukuran atau catatan medis untuk peserta <strong>{{ $pemeriksaan->peserta->nama }}</strong>.
                </p>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-900">
                <span class="h-2 w-2 rounded-full bg-teal-600"></span>
                {{ $pemeriksaan->peserta->label_kategori }}
            </div>
        </header>

        <form method="POST" action="{{ route('kader.pemeriksaan.update', $pemeriksaan) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="border-b border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-900 sm:px-7" role="alert">
                    <p class="font-bold">Periksa kembali data yang diisi.</p>
                    <ul class="mt-1 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-6 p-5 sm:p-7">
                {{-- Data Peserta & Tanggal --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Peserta Posyandu</span>
                        <p class="font-extrabold text-slate-800 mt-0.5 text-base">{{ $pemeriksaan->peserta->nama }}</p>
                        <p class="text-xs text-slate-500">NIK: {{ $pemeriksaan->peserta->nik ?? '-' }} &middot; KK: {{ $pemeriksaan->peserta->keluarga->no_kk ?? '-' }}</p>
                    </div>
                    <div class="w-full sm:w-auto">
                        <label for="tanggal_pemeriksaan" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Tanggal Pemeriksaan *</label>
                        <input
                            id="tanggal_pemeriksaan"
                            name="tanggal_pemeriksaan"
                            type="date"
                            max="{{ now()->toDateString() }}"
                            value="{{ old('tanggal_pemeriksaan', $pemeriksaan->tanggal_pemeriksaan?->format('Y-m-d')) }}"
                            required
                            class="rounded-xl border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600"
                        >
                    </div>
                </div>

                {{-- Kolom Spesifik Kategori --}}
                @if ($pemeriksaan->peserta->kategori === 'balita')
                    @php($balita = $pemeriksaan->balita)
                    <fieldset class="space-y-4 border-t border-slate-100 pt-5">
                        <legend class="text-sm font-bold uppercase tracking-wider text-teal-800">Antropometri Balita</legend>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="berat_badan" class="mb-1.5 block text-sm font-semibold text-slate-700">Berat badan (kg) *</label>
                                <input id="berat_badan" name="berat_badan" type="number" step="0.01" min="0.1" value="{{ old('berat_badan', $balita?->berat_badan) }}" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="tinggi_badan" class="mb-1.5 block text-sm font-semibold text-slate-700">Tinggi / Panjang badan (cm)</label>
                                <input id="tinggi_badan" name="tinggi_badan" type="number" step="0.01" min="0.1" value="{{ old('tinggi_badan', $balita?->tinggi_badan) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="lingkar_kepala" class="mb-1.5 block text-sm font-semibold text-slate-700">Lingkar kepala (cm)</label>
                                <input id="lingkar_kepala" name="lingkar_kepala" type="number" step="0.01" min="0.1" value="{{ old('lingkar_kepala', $balita?->lingkar_kepala) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="status_gizi" class="mb-1.5 block text-sm font-semibold text-slate-700">Status gizi</label>
                                <select id="status_gizi" name="status_gizi" class="w-full rounded-xl border-slate-300 bg-white px-3 py-2.5 text-sm">
                                    <option value="">Pilih status</option>
                                    @foreach (['Gizi baik', 'Gizi kurang', 'Gizi buruk', 'Berisiko gizi lebih', 'Gizi lebih', 'Obesitas', 'Normal'] as $status)
                                        <option value="{{ $status }}" @selected(old('status_gizi', $balita?->catatan_gizi) === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="perkembangan" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan tumbuh kembang</label>
                                <textarea id="perkembangan" name="perkembangan" rows="2" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">{{ old('perkembangan', $balita?->perkembangan) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @elseif ($pemeriksaan->peserta->kategori === 'ibu_hamil')
                    @php($bumil = $pemeriksaan->bumil)
                    <fieldset class="space-y-4 border-t border-slate-100 pt-5">
                        <legend class="text-sm font-bold uppercase tracking-wider text-rose-800">Pemeriksaan Ibu Hamil</legend>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="berat_badan" class="mb-1.5 block text-sm font-semibold text-slate-700">Berat badan (kg) *</label>
                                <input id="berat_badan" name="berat_badan" type="number" step="0.01" min="0.1" value="{{ old('berat_badan', $bumil?->berat_badan) }}" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="usia_kehamilan" class="mb-1.5 block text-sm font-semibold text-slate-700">Usia kehamilan (minggu)</label>
                                <input id="usia_kehamilan" name="usia_kehamilan" type="number" min="1" max="45" value="{{ old('usia_kehamilan', $bumil?->usia_kehamilan) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="tekanan_darah" class="mb-1.5 block text-sm font-semibold text-slate-700">Tekanan darah</label>
                                <input id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', $bumil?->tekanan_darah) }}" placeholder="120/80" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="tinggi_fundus" class="mb-1.5 block text-sm font-semibold text-slate-700">Tinggi fundus (cm)</label>
                                <input id="tinggi_fundus" name="tinggi_fundus" type="number" step="0.01" min="0.1" value="{{ old('tinggi_fundus', $bumil?->tinggi_fundus) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="denyut_jantung_janin" class="mb-1.5 block text-sm font-semibold text-slate-700">Denyut jantung janin (bpm)</label>
                                <input id="denyut_jantung_janin" name="denyut_jantung_janin" type="number" min="1" value="{{ old('denyut_jantung_janin', $bumil?->denyut_jantung_janin) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="catatan_kehamilan" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan kehamilan</label>
                                <textarea id="catatan_kehamilan" name="catatan_kehamilan" rows="2" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">{{ old('catatan_kehamilan', $bumil?->catatan_kehamilan) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @elseif ($pemeriksaan->peserta->kategori === 'lansia')
                    @php($lansia = $pemeriksaan->lansia)
                    <fieldset class="space-y-4 border-t border-slate-100 pt-5">
                        <legend class="text-sm font-bold uppercase tracking-wider text-violet-800">Pemeriksaan Lansia</legend>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="berat_badan" class="mb-1.5 block text-sm font-semibold text-slate-700">Berat badan (kg) *</label>
                                <input id="berat_badan" name="berat_badan" type="number" step="0.01" min="0.1" value="{{ old('berat_badan', $lansia?->berat_badan) }}" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="tekanan_darah" class="mb-1.5 block text-sm font-semibold text-slate-700">Tekanan darah</label>
                                <input id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', $lansia?->tekanan_darah) }}" placeholder="120/80" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="gula_darah" class="mb-1.5 block text-sm font-semibold text-slate-700">Gula darah (mg/dL)</label>
                                <input id="gula_darah" name="gula_darah" type="number" step="0.01" min="0.1" value="{{ old('gula_darah', $lansia?->gula_darah) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="kolesterol" class="mb-1.5 block text-sm font-semibold text-slate-700">Kolesterol (mg/dL)</label>
                                <input id="kolesterol" name="kolesterol" type="number" step="0.01" min="0.1" value="{{ old('kolesterol', $lansia?->kolesterol) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="asam_urat" class="mb-1.5 block text-sm font-semibold text-slate-700">Asam urat (mg/dL)</label>
                                <input id="asam_urat" name="asam_urat" type="number" step="0.01" min="0.1" value="{{ old('asam_urat', $lansia?->asam_urat) }}" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="catatan_kesehatan" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan kesehatan</label>
                                <textarea id="catatan_kesehatan" name="catatan_kesehatan" rows="2" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">{{ old('catatan_kesehatan', $lansia?->catatan_kesehatan) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endif

                {{-- Keluhan & Catatan --}}
                <div class="space-y-4 border-t border-slate-100 pt-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Keluhan & Rekomendasi</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="keluhan" class="mb-1.5 block text-sm font-semibold text-slate-700">Keluhan peserta</label>
                            <textarea id="keluhan" name="keluhan" rows="3" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">{{ old('keluhan', $pemeriksaan->keluhan) }}</textarea>
                        </div>
                        <div>
                            <label for="catatan" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan / anjuran kader</label>
                            <textarea id="catatan" name="catatan" rows="3" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm">{{ old('catatan', $pemeriksaan->catatan) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <a href="{{ route('kader.pemeriksaan.show', $pemeriksaan) }}" class="inline-flex justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-800"
                >
                    Simpan Perubahan
                </button>
            </footer>
        </form>
    </div>
</x-app-layout>
