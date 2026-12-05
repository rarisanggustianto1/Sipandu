<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use LogicException;
use UnexpectedValueException;

class VercelBlobStorage
{
    private const API_URL = 'https://vercel.com/api/blob';

    // Matches the current Vercel Blob SDK request protocol.
    private const API_VERSION = '13';

    public function upload(UploadedFile $file): string
    {
        $credentials = $this->credentials();
        $extension = $file->guessExtension();

        if (! $extension) {
            throw new UnexpectedValueException('The uploaded image type could not be determined.');
        }

        $pathname = 'edukasi/'.Str::uuid().'.'.$extension;
        $mimeType = $file->getMimeType() ?? 'application/octet-stream';

        $response = $this->request($credentials)
            ->withHeaders([
                'x-vercel-blob-access' => 'public',
                'x-content-type' => $mimeType,
                'x-add-random-suffix' => '0',
            ])
            ->withBody($file->getContent(), $mimeType)
            ->put(self::API_URL.'/?'.http_build_query(['pathname' => $pathname]))
            ->throw();

        $url = $response->json('url');

        if (! is_string($url) || ! $this->belongsToStore($url, $credentials['store_id'])) {
            throw new UnexpectedValueException('Vercel Blob returned an invalid image URL.');
        }

        return $url;
    }

    public function deleteIfOwned(string $url): void
    {
        $host = parse_url($url, PHP_URL_HOST);
        $scheme = parse_url($url, PHP_URL_SCHEME);

        if ($scheme !== 'https' || ! is_string($host) || ! str_ends_with($host, '.public.blob.vercel-storage.com')) {
            return;
        }

        $credentials = $this->credentials();
        $expectedHost = $credentials['store_id'].'.public.blob.vercel-storage.com';

        if (strtolower($host) !== strtolower($expectedHost)) {
            return;
        }

        $this->request($credentials)
            ->post(self::API_URL.'/delete', ['urls' => [$url]])
            ->throw();
    }

    /**
     * @return array{token: string, store_id: string}
     */
    private function credentials(): array
    {
        $token = config('services.vercel_blob.token');

        if (! is_string($token) || trim($token) === '') {
            throw new LogicException('The Vercel Blob read-write token is not configured.');
        }

        $parts = explode('_', trim($token));

        if (array_slice($parts, 0, 3) !== ['vercel', 'blob', 'rw'] || empty($parts[3])) {
            throw new LogicException('The configured Vercel Blob token has an invalid format.');
        }

        return [
            'token' => trim($token),
            'store_id' => $parts[3],
        ];
    }

    /**
     * @param  array{token: string, store_id: string}  $credentials
     */
    private function request(array $credentials): PendingRequest
    {
        $requestId = $credentials['store_id'].':'.(int) (microtime(true) * 1000).':'.Str::random(12);

        return Http::connectTimeout(5)
            ->timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer '.$credentials['token'],
                'x-api-version' => self::API_VERSION,
                'x-api-blob-request-id' => $requestId,
                'x-api-blob-request-attempt' => '0',
                'x-vercel-blob-store-id' => $credentials['store_id'],
            ]);
    }

    private function belongsToStore(string $url, string $storeId): bool
    {
        $parts = parse_url($url);

        return is_array($parts)
            && ($parts['scheme'] ?? null) === 'https'
            && strtolower($parts['host'] ?? '') === strtolower($storeId.'.public.blob.vercel-storage.com');
    }
}
