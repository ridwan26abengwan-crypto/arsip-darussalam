<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetService
{
    public static function kirim(array $payload): bool
    {
        $url = config('arsip_drive.script_url');
        if (empty($url)) {
            Log::warning('GOOGLE_SCRIPT_URL belum diset; data tidak dikirim ke Google Sheet.');
            return false;
        }

        try {
            $res = Http::timeout(60)->post($url, $payload);
            if (!$res->successful()) {
                Log::warning('Google Sheet script HTTP ' . $res->status() . ': ' . substr($res->body(), 0, 300));
                return false;
            }
            $json = $res->json();
            if (is_array($json) && array_key_exists('ok', $json) && !$json['ok']) {
                Log::warning('Google Sheet script menolak data: ' . ($json['message'] ?? 'unknown'));
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim ke Google Sheet: ' . $e->getMessage());
            return false;
        }
    }
}
