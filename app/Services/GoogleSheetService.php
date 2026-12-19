<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetService
{
    public static function kirim(array $payload): bool
    {
        $url = env('GOOGLE_SCRIPT_URL');
        if (empty($url)) {
            return false;
        }

        try {
            $res = Http::timeout(60)->post($url, $payload);
            return $res->successful();
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim ke Google Sheet: ' . $e->getMessage());
            return false;
        }
    }
}