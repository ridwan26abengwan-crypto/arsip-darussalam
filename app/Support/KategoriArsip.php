<?php

namespace App\Support;

class KategoriArsip
{
    /** @return array<string,string> nama => jenis */
    public static function semua(): array
    {
        return (array) config('kategori_arsip', []);
    }

    public static function nama(): array
    {
        return array_keys(self::semua());
    }

    /** Nama kategori untuk satu jenis (dokumentasi|file). */
    public static function untukJenis(string $jenis): array
    {
        return array_keys(array_filter(self::semua(), fn ($j) => $j === $jenis));
    }

    public static function jenisDari(?string $nama, string $default = 'file'): string
    {
        return self::semua()[$nama] ?? $default;
    }

    public static function ada(?string $nama): bool
    {
        return $nama !== null && array_key_exists($nama, self::semua());
    }
}
