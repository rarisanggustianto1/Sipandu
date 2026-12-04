<?php

namespace App\Http\Controllers\Puskesmas;

use App\Http\Controllers\Controller;
use App\Models\Kader\Imunisasi;
use App\Models\Peserta\Peserta;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ImunisasiController extends Controller
{
    public function index()
    {
        $puskesmasId = Auth::user()->puskesmas_id;

        Imunisasi::whereHas('peserta.keluarga.posyandu', fn ($query) => $query->where('puskesmas_id', $puskesmasId))
            ->whereIn('status', ['terjadwal', 'Terjadwal'])
            ->whereDate('tanggal_jadwal', '<', Carbon::today())
            ->update(['status' => 'terlewat']);

        $imunisasi = Imunisasi::with(['peserta.keluarga.posyandu'])
            ->whereHas('peserta.keluarga.posyandu', fn ($query) => $query->where('puskesmas_id', $puskesmasId))
            ->latest('tanggal_jadwal')
            ->paginate(15);

        return view('puskesmas.imunisasi.index', compact('imunisasi'));
    }

    public function create()
    {
        $puskesmasId = Auth::user()->puskesmas_id;
        $pesertas = $this->pesertaQuery($puskesmasId)
            ->orderBy('nama')
            ->get();

        return view('puskesmas.imunisasi.form', compact('pesertas'));
    }

    public function store(Request $request)
    {
        $pesertaId = $this->authorizePeserta($request);
        $validated = $this->validateImunisasi($request);
        $validated['peserta_id'] = $pesertaId;

        Imunisasi::create($validated);

        return redirect()
            ->route('puskesmas.imunisasi.index')
            ->with('success', 'Jadwal imunisasi berhasil ditambahkan.');
    }

    public function edit(Imunisasi $imunisasi)
    {
        $this->authorizePuskesmas($imunisasi);

        $puskesmasId = Auth::user()->puskesmas_id;
        $pesertas = $this->pesertaQuery($puskesmasId)
            ->orderBy('nama')
            ->get();

        return view('puskesmas.imunisasi.form', compact('imunisasi', 'pesertas'));
    }

    public function update(Request $request, Imunisasi $imunisasi)
    {
        $this->authorizePuskesmas($imunisasi);
        $pesertaId = $this->authorizePeserta($request);

        $validated = $this->validateImunisasi($request, $imunisasi);
        $validated['peserta_id'] = $pesertaId;

        $imunisasi->update($validated);

        return redirect()
            ->route('puskesmas.imunisasi.index')
            ->with('success', 'Jadwal imunisasi berhasil diperbarui.');
    }

    public function destroy(Imunisasi $imunisasi)
    {
        $this->authorizePuskesmas($imunisasi);
        $imunisasi->delete();

        return redirect()
            ->route('puskesmas.imunisasi.index')
            ->with('success', 'Data imunisasi berhasil dihapus.');
    }

    /**
     * Validasi aturan bisnis tanggal jadwal & transisi status imunisasi
     */
    protected function validateImunisasi(Request $request, ?Imunisasi $imunisasi = null): array
    {
        $validated = $request->validate([
            'jenis_imunisasi' => ['required', 'string', 'max:100'],
            'tanggal_jadwal' => ['required', 'date'],
            'tanggal_pemberian' => [
                'nullable',
                'date',
                'required_if:status,selesai',
                'before_or_equal:today',
            ],
            'status' => ['required', Rule::in(['terjadwal', 'selesai', 'terlewat'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_pemberian.required_if' => 'Tanggal pemberian wajib diisi jika status imunisasi Selesai.',
            'tanggal_pemberian.before_or_equal' => 'Tanggal pemberian tidak boleh melebihi hari ini.',
        ]);

        $isPastDate = Carbon::parse($validated['tanggal_jadwal'])->lt(Carbon::today());

        if ($isPastDate && $validated['status'] === 'terjadwal') {
            throw ValidationException::withMessages([
                'status' => 'Tanggal jadwal sudah lewat. Status tidak boleh Terjadwal, pilih Selesai atau Terlewat.',
            ]);
        }

        if ($imunisasi && strtolower($imunisasi->status) === 'selesai' && $validated['status'] === 'terjadwal') {
            throw ValidationException::withMessages([
                'status' => 'Imunisasi yang sudah Selesai tidak dapat dikembalikan ke status Terjadwal.',
            ]);
        }

        if ($validated['status'] !== 'selesai') {
            $validated['tanggal_pemberian'] = null;
        }

        return $validated;
    }

    private function authorizePeserta(Request $request): int
    {
        $validated = $request->validate([
            'peserta_id' => ['required', 'integer', Rule::exists('peserta', 'id')],
        ]);

        return (int) $this->pesertaQuery(Auth::user()->puskesmas_id)
            ->findOrFail($validated['peserta_id'])
            ->getKey();
    }

    private function pesertaQuery(int $puskesmasId): Builder
    {
        return Peserta::query()->whereHas('keluarga.posyandu', fn (Builder $query) => $query
            ->where('puskesmas_id', $puskesmasId));
    }

    protected function authorizePuskesmas(Imunisasi $imunisasi): void
    {
        abort_if(
            $imunisasi->peserta?->keluarga?->posyandu?->puskesmas_id !== Auth::user()->puskesmas_id,
            403
        );
    }
}
