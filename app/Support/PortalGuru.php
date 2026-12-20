<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

/** Pengaturan halaman publik guru (/kirim-arsip), disimpan di tabel settings. */
class PortalGuru
{
    public const DEFAULT_UNITS = ['MIS Darussalam (Madrasah Ibtidaiyah)'];
    public const DEFAULT_JUDUL = 'FORM PENGISIAN ARSIP & DOKUMENTASI GURU';
    public const DEFAULT_SUBJUDUL = 'Silakan lengkapi data kegiatan dan unggah file pendukung. Data otomatis tersimpan di Dashboard Admin, Google Drive, & Google Sheets.';
    public const DEFAULT_SUKSES = 'Dokumen berhasil dikirim dan tersimpan di arsip. Terima kasih.';

    public static function get(string $key, $default = null)
    {
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }
            $v = Setting::getValue($key);
            return ($v === null || $v === '') ? $default : $v;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function aktif(): bool
    {
        return self::get('portal_aktif', '1') !== '0';
    }

    public static function judul(): string
    {
        return (string) self::get('portal_judul', self::DEFAULT_JUDUL);
    }

    public static function subjudul(): string
    {
        return (string) self::get('portal_subjudul', self::DEFAULT_SUBJUDUL);
    }

    public static function pesanSukses(): string
    {
        return (string) self::get('portal_sukses', self::DEFAULT_SUKSES);
    }

    /** @return string[] */
    public static function units(): array
    {
        $u = self::baris((string) self::get('portal_unit', ''));
        return $u ?: self::DEFAULT_UNITS;
    }

    /** @return string[] baris tidak kosong */
    public static function baris(string $teks): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $teks) ?: []), fn ($l) => $l !== ''));
    }
}
