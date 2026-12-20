<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleDriveScriptService
{
    public static function tentukanKategori(string $jenis, UploadedFile $file): string
    {
        if ($jenis === 'sarana') {
            return 'sarana';
        }

        if ($jenis === 'file') {
            return 'file';
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));
        $mime = strtolower((string) $file->getMimeType());
        $videoExts = ['mp4', 'mov', 'avi', 'mkv', 'webm', '3gp'];

        if (in_array($ext, $videoExts, true) || str_starts_with($mime, 'video/')) {
            return 'video';
        }

        return 'foto';
    }

    public static function uploadFile(UploadedFile $file, string $jenis, array $meta = []): array
    {
        $url = config('arsip_drive.script_url');
        if (empty($url)) {
            Log::warning('GOOGLE_SCRIPT_URL belum diset; file tidak diupload ke Google Drive.');
            return ['ok' => false, 'reason' => 'empty_url'];
        }

        $maxBytes = (int) config('arsip_drive.max_bytes', 25 * 1024 * 1024);
        $size = (int) $file->getSize();
        if ($size <= 0 || $size > $maxBytes) {
            return ['ok' => false, 'reason' => 'size_limit'];
        }

        try {
            $rawContent = file_get_contents($file->getRealPath());
            if ($rawContent === false) {
                return ['ok' => false, 'reason' => 'read_failed'];
            }

            $kategori = $meta['kategori'] ?? self::tentukanKategori($jenis, $file);
            $prefix = date('Ymd_His') . '_';
            $cleanName = $prefix . $file->getClientOriginalName();

            $payload = [
                'tipe'        => 'arsip_upload',
                'jenis'       => $jenis,
                'kategori'    => $kategori,
                'kelas'       => $meta['kelas'] ?? null,
                'kategori_arsip' => $meta['kategori_arsip'] ?? null,
                'nama_arsip'  => $meta['nama_arsip'] ?? null,
                'tanggal'     => $meta['tanggal'] ?? null,
                'keterangan'  => $meta['keterangan'] ?? null,
                'nama_file'   => $cleanName,
                'ekstensi'    => strtolower($file->getClientOriginalExtension()),
                'mime_type'   => $file->getMimeType() ?: 'application/octet-stream',
                'file_base64' => base64_encode($rawContent),
            ];

            $res = Http::timeout(120)->post($url, $payload);
            if (!$res->successful()) {
                Log::warning('Gagal upload ke Google Drive Script: HTTP ' . $res->status());
                return ['ok' => false, 'reason' => 'http_' . $res->status()];
            }

            $json = $res->json();
            if (is_array($json) && array_key_exists('ok', $json) && !$json['ok']) {
                Log::warning('Google Drive Script menolak upload: ' . ($json['message'] ?? 'unknown'));
                return ['ok' => false, 'reason' => 'script_error'];
            }

            return ['ok' => true, 'kategori' => $kategori, 'data' => $json];
        } catch (\Throwable $e) {
            Log::warning('Exception upload ke Google Drive Script: ' . $e->getMessage());
            return ['ok' => false, 'reason' => 'exception'];
        }
    }
}