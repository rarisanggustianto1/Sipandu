<?php

namespace Tests\Feature;

use App\Models\Dinas\Edukasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EdukasiImageUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_education_page_uses_blob_urls_and_preserves_existing_external_urls(): void
    {
        $user = User::factory()->create(['role' => 'keluarga']);

        Edukasi::create([
            'judul' => 'Materi dengan gambar Vercel Blob',
            'isi' => 'Isi materi.',
            'kategori' => 'umum',
            'gambar' => 'https://store123.public.blob.vercel-storage.com/edukasi/sampul.jpg',
            'tanggal_publikasi' => '2026-01-01',
            'status_aktif' => true,
        ]);

        Edukasi::create([
            'judul' => 'Materi dengan URL lama',
            'isi' => 'Isi materi.',
            'kategori' => 'umum',
            'gambar' => 'https://legacy.example.test/sampul.jpg',
            'tanggal_publikasi' => '2026-01-02',
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($user)->get(route('peserta.edukasi.index'));

        $response->assertOk()
            ->assertSee('https://store123.public.blob.vercel-storage.com/edukasi/sampul.jpg')
            ->assertSee('https://legacy.example.test/sampul.jpg');
    }
}
