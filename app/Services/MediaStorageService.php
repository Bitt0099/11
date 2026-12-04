<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorageService
{
    /**
     * Upload foto ke Supabase Storage jika dikonfigurasi, atau fallback ke disk lokal public.
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $apiKey = (string) config('services.supabase.key');
        $bucket = trim((string) config('services.supabase.bucket', 'complaints-media'), '/');

        if ($baseUrl !== '' && $apiKey !== '') {
            $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
            $filename = date('YmdHis').'_'.Str::random(10).'.'.$extension;
            $objectPath = trim($folder, '/').'/'.$filename;

            $endpoint = "{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

            $response = Http::withHeaders([
                'apikey' => $apiKey,
                'Authorization' => 'Bearer '.$apiKey,
                'x-upsert' => 'true',
            ])
                ->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
                ->post($endpoint);

            if ($response->failed()) {
                throw new RuntimeException('Gagal mengunggah foto ke Supabase Storage: '.$response->body());
            }

            return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
        }

        return $file->store($folder, 'public');
    }

    /**
     * Menghasilkan URL gambar publik baik dari URL eksternal (Supabase) maupun path lokal.
     */
    public static function publicUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
