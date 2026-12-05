<?php

namespace Tests\Feature\Services;

use App\Services\VercelBlobStorage;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VercelBlobStorageTest extends TestCase
{
    public function test_upload_returns_the_public_blob_url_and_sends_the_file(): void
    {
        $blobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/cover.jpg';
        $file = UploadedFile::fake()->image('cover.jpg');

        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response(['url' => $blobUrl]),
        ]);

        $url = app(VercelBlobStorage::class)->upload($file);

        $this->assertSame($blobUrl, $url);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'PUT'
            && str_starts_with($request->url(), 'https://vercel.com/api/blob/?pathname=edukasi%2F')
            && $request->hasHeader('Authorization', 'Bearer vercel_blob_rw_store123_fakeSecret')
            && $request->hasHeader('x-api-version', '13')
            && $request->hasHeader('x-vercel-blob-store-id', 'store123')
            && $request->hasHeader('x-vercel-blob-access', 'public')
            && $request->body() === $file->getContent());
    }

    public function test_delete_removes_a_blob_from_the_connected_store(): void
    {
        $blobUrl = 'https://store123.public.blob.vercel-storage.com/edukasi/cover.jpg';

        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response([], 200),
        ]);

        app(VercelBlobStorage::class)->deleteIfOwned($blobUrl);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
            && $request->url() === 'https://vercel.com/api/blob/delete'
            && $request->data() === ['urls' => [$blobUrl]]);
    }

    public function test_delete_does_not_send_urls_from_other_hosts_to_vercel(): void
    {
        Http::preventStrayRequests();
        Http::fake(['vercel.com/api/blob/*' => Http::response([], 200)]);

        app(VercelBlobStorage::class)->deleteIfOwned('https://legacy.example.test/cover.jpg');

        Http::assertNothingSent();
    }

    public function test_upload_throws_when_vercel_blob_rejects_the_request(): void
    {
        config(['services.vercel_blob.token' => 'vercel_blob_rw_store123_fakeSecret']);
        Http::preventStrayRequests();
        Http::fake([
            'vercel.com/api/blob/*' => Http::response(['error' => 'rejected'], 500),
        ]);

        $this->expectException(RequestException::class);

        app(VercelBlobStorage::class)->upload(UploadedFile::fake()->image('cover.jpg'));
    }
}
