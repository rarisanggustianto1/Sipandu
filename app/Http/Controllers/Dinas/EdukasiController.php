<?php

namespace App\Http\Controllers\Dinas;

use App\Http\Controllers\Controller;
use App\Models\Dinas\Edukasi;
use App\Services\VercelBlobStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use LogicException;
use Smalot\PdfParser\Parser;

class EdukasiController extends Controller
{
    public function index()
    {
        $edukasi = Edukasi::latest()->paginate(10);

        return view('dinas.edukasi.index', compact('edukasi'));
    }

    public function create()
    {
        return view('dinas.edukasi.create');
    }

    public function importPdf(Request $request)
    {
        $request->validate([
            'pdf' => [
                'required',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ]);

        $parser = new Parser;

        try {
            $pdf = $parser->parseFile(
                $request->file('pdf')->getRealPath()
            );

            $isi = trim($pdf->getText());
        } catch (\Throwable $e) {
            return back()->withErrors([
                'pdf' => 'PDF tidak dapat dibaca. Gunakan PDF berbasis teks yang valid.',
            ]);
        }

        if ($isi === '') {
            return back()->withErrors([
                'pdf' => 'Teks PDF tidak ditemukan. PDF hasil scan membutuhkan OCR.',
            ]);
        }

        return redirect()
            ->route('dinas.edukasi.create')
            ->withInput([
                'judul' => $request->input('judul', ''),
                'isi' => $isi,
                'kategori' => $request->input('kategori', 'umum'),
                'status_aktif' => $request->input('status_aktif', '0'),
                'tanggal_publikasi' => $request->input('tanggal_publikasi', ''),
            ])
            ->with('success', 'PDF berhasil diimpor. Periksa dan edit isi artikel sebelum menyimpan.');
    }

    public function store(Request $request, VercelBlobStorage $blobStorage): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => [
                'required',
                Rule::in(['umum', 'balita', 'ibu_hamil', 'lansia']),
            ],
            // Keep uploads below Vercel's 4.5 MB Function request-body limit.
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'tanggal_publikasi' => 'nullable|date',
            'status_aktif' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $uploadedImage = $request->file('gambar');

            if (! $uploadedImage instanceof UploadedFile) {
                throw new LogicException('The uploaded education image is unavailable.');
            }

            $validated['gambar'] = $blobStorage->upload($uploadedImage);
        }

        Edukasi::create($validated);

        return redirect()
            ->route('dinas.edukasi.index')
            ->with('success', 'Artikel edukasi berhasil ditambahkan.');
    }

    public function edit(Edukasi $edukasi)
    {
        return view('dinas.edukasi.edit', compact('edukasi'));
    }

    public function update(Request $request, Edukasi $edukasi, VercelBlobStorage $blobStorage): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => [
                'required',
                Rule::in(['umum', 'balita', 'ibu_hamil', 'lansia']),
            ],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'tanggal_publikasi' => 'nullable|date',
            'status_aktif' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $uploadedImage = $request->file('gambar');

            if (! $uploadedImage instanceof UploadedFile) {
                throw new LogicException('The uploaded education image is unavailable.');
            }

            $oldImage = $edukasi->gambar;

            $validated['gambar'] = $blobStorage->upload($uploadedImage);

            $edukasi->update($validated);

            if ($oldImage) {
                $this->deleteImage($oldImage, $blobStorage);
            }
        } else {
            unset($validated['gambar']);
            $edukasi->update($validated);
        }

        return redirect()
            ->route('dinas.edukasi.index')
            ->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    public function destroy(Edukasi $edukasi, VercelBlobStorage $blobStorage): RedirectResponse
    {
        $gambar = $edukasi->gambar;

        $edukasi->delete();

        if ($gambar) {
            $this->deleteImage($gambar, $blobStorage);
        }

        return redirect()
            ->route('dinas.edukasi.index')
            ->with('success', 'Artikel edukasi berhasil dihapus.');
    }

    private function deleteImage(string $image, VercelBlobStorage $blobStorage): void
    {
        if (Str::startsWith($image, ['http://', 'https://'])) {
            $blobStorage->deleteIfOwned($image);

            return;
        }

        Storage::disk('public')->delete($image);
    }
}
