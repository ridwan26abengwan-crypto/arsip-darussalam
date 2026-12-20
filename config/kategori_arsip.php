<?php

/*
| Sumber tunggal daftar kategori arsip. Dipakai oleh form admin (modal Tambah Arsip),
| form publik guru (/kirim-arsip), tabel admin, dan payload Google Apps Script.
|
| Format: 'Nama Kategori' => 'jenis'
|   jenis 'dokumentasi' = masuk menu Arsip Dokumentasi (Foto/Video)
|   jenis 'file'        = masuk menu Arsip File (dokumen)
| Foto/video (jpg, jpeg, png, webp, gif, mp4, dst.) SELALU dikenali sebagai foto/video
| dan dikirim ke Apps Script dengan kategori "foto"/"video", apa pun kategori yang dipilih.
|
| Untuk menambah/mengubah kategori cukup edit daftar di bawah ini.
*/
return [
    // Dokumentasi (foto/video)
    'Foto Absen Siswa'                           => 'dokumentasi',
    'Foto Kegiatan Pembelajaran'                 => 'dokumentasi',
    'Dokumentasi Kegiatan Sekolah / Pembelajaran' => 'dokumentasi',
    'Foto Kegiatan Ekstrakurikuler'              => 'dokumentasi',
    'Foto Kegiatan Keagamaan'                    => 'dokumentasi',

    // Dokumen / file
    'Modul Ajar'                                 => 'file',
    'TP (Tujuan Pembelajaran)'                   => 'file',
    'ATP (Alur Tujuan Pembelajaran)'             => 'file',
    'KKTP (Kriteria Ketercapaian TP)'            => 'file',
    'Prota / Promes'                             => 'file',
    'Jurnal Mengajar'                            => 'file',
    'Daftar Nilai / Rapor'                       => 'file',
    'Administrasi / Dokumen Guru'                => 'file',
    'Laporan Kegiatan'                           => 'file',
    'Lainnya'                                    => 'file',
];
