<?php

namespace App\Support;

class KategoriArsip
{
    /** @return array<string,string> nama => jenis */
    public static function semua(): array
    {
        // Diatur admin di Pengaturan > Halaman Guru ("Nama | dokumentasi|file"); default dari config.
        $teks = (string) PortalGuru::get('kategori_arsip_custom', '');
        $hasil = [];
        foreach (PortalGuru::baris($teks) as $baris) {
            [$nama, $jenis] = array_pad(array_map('trim', explode('|', $baris, 2)), 2, 'file');
            $nama = str_replace(',', ' ', $nama);
            if ($nama !== '') {
                $hasil[$nama] = $jenis === 'dokumentasi' ? 'dokumentasi' : 'file';
            }
        }
        return $hasil ?: (array) config('kategori_arsip', []);
    }

    /** Teks "Nama | jenis" per baris untuk textarea pengaturan. */
    public static function keTeks(): string
    {
        return implode("\n", array_map(fn ($n, $j) => "$n | $j", array_keys(self::semua()), self::semua()));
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
