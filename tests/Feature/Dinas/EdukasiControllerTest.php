<?php

namespace Tests\Feature\Dinas;

use App\Models\Dinas\Edukasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EdukasiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dinas_upload_persists_the_vercel_blob_url(): void
    {
        $this->seed(DatabaseSeeder::class);
        $blobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/cover.jpg';

        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response(['url' => $blobUrl]),
        ]);

        $dinasUser = User::query()->where('email', 'dinas@gmail.com')->firstOrFail();

        $this->actingAs($dinasUser)
            ->post(route('dinas.edukasi.store'), [
                'judul' => 'Edukasi dari Blob',
                'isi' => 'Materi kesehatan.',
                'kategori' => 'umum',
                'gambar' => UploadedFile::fake()->image('cover.jpg'),
                'tanggal_publikasi' => '2026-01-03',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('dinas.edukasi.index'));

        $this->assertDatabaseHas('edukasi', [
            'judul' => 'Edukasi dari Blob',
            'gambar' => $blobUrl,
        ]);
    }

    public function test_dinas_upload_rejects_images_above_vercel_request_limit(): void
    {
        $this->seed(DatabaseSeeder::class);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response([
                'url' => 'https://store123.public.blob.vercel-storage.com/edukasi/cover.jpg',
            ]),
        ]);

        $dinasUser = User::query()->where('email', 'dinas@gmail.com')->firstOrFail();

        $this->actingAs($dinasUser)
            ->from(route('dinas.edukasi.create'))
            ->post(route('dinas.edukasi.store'), [
                'judul' => 'Edukasi gambar terlalu besar',
                'isi' => 'Materi kesehatan.',
                'kategori' => 'umum',
                'gambar' => UploadedFile::fake()->image('large.jpg')->size(4097),
                'tanggal_publikasi' => '2026-01-03',
                'status_aktif' => '1',
            ])
            ->assertSessionHasErrors('gambar');

        Http::assertNothingSent();
    }

    public function test_dinas_update_replaces_the_blob_image_and_deletes_the_previous_one(): void
    {
        $this->seed(DatabaseSeeder::class);
        $oldBlobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/old-cover.jpg';
        $newBlobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/new-cover.jpg';

        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fakeSequence('vercel.com/api/blob/*')
            ->push(['url' => $newBlobUrl])
            ->push([], 200);

        $dinasUser = User::query()->where('email', 'dinas@gmail.com')->firstOrFail();
        $edukasi = Edukasi::create([
            'judul' => 'Edukasi lama',
            'isi' => 'Materi kesehatan.',
            'kategori' => 'umum',
            'gambar' => $oldBlobUrl,
            'tanggal_publikasi' => '2026-01-03',
            'status_aktif' => true,
        ]);

        $this->actingAs($dinasUser)
            ->put(route('dinas.edukasi.update', $edukasi), [
                'judul' => 'Edukasi diperbarui',
                'isi' => 'Materi kesehatan terbaru.',
                'kategori' => 'umum',
                'gambar' => UploadedFile::fake()->image('new-cover.jpg'),
                'tanggal_publikasi' => '2026-01-04',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('dinas.edukasi.index'));

        $this->assertDatabaseHas('edukasi', [
            'id' => $edukasi->id,
            'judul' => 'Edukasi diperbarui',
            'gambar' => $newBlobUrl,
        ]);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
            && $request->url() === 'https://vercel.com/api/blob/delete'
            && $request->data() === ['urls' => [$oldBlobUrl]]);
    }

    public function test_dinas_deletes_education_image_from_vercel_blob(): void
    {
        $this->seed(DatabaseSeeder::class);
        $blobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/cover.jpg';

        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response([], 200),
        ]);

        $dinasUser = User::query()->where('email', 'dinas@gmail.com')->firstOrFail();
        $edukasi = Edukasi::create([
            'judul' => 'Edukasi untuk dihapus',
            'isi' => 'Materi kesehatan.',
            'kategori' => 'umum',
            'gambar' => $blobUrl,
            'tanggal_publikasi' => '2026-01-03',
            'status_aktif' => true,
        ]);

        $this->actingAs($dinasUser)
            ->delete(route('dinas.edukasi.destroy', $edukasi))
            ->assertRedirect(route('dinas.edukasi.index'));

        $this->assertDatabaseMissing('edukasi', ['id' => $edukasi->id]);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
            && $request->url() === 'https://vercel.com/api/blob/delete'
            && $request->data() === ['urls' => [$blobUrl]]);
    }
}
