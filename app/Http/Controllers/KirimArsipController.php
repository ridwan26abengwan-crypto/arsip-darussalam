<?php
namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Services\GoogleDriveScriptService;
use App\Services\GoogleSheetService;
use Illuminate\Http\Request;

class KirimArsipController extends Controller
{
    public const UNITS = [
        'MIS Darussalam (Madrasah Ibtidaiyah)',
    ];

    public const KATEGORI = [
        'Dokumentasi Kegiatan Sekolah / Pembelajaran' => 'dokumentasi',
        'Administrasi / Dokumen Guru'                 => 'file',
        'Laporan Kegiatan'                            => 'file',
        'Lainnya'                                     => 'file',
    ];

    public function form()
    {
        return view('kirim-arsip.form', [
            'units' => self::UNITS,
            'kategori' => array_keys(self::KATEGORI),
            'pinAktif' => !empty(config('arsip_drive.guru_pin')),
        ]);
    }

    public function store(Request $request)
    {
        $pin = (string) config('arsip_drive.guru_pin');
        if ($pin === '') {
            return back()->withInput()->withErrors(['pin' => 'Portal belum aktif: PIN guru belum diatur oleh admin.']);
        }

        $data = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'unit_guru' => 'required|string|max:255',
            'mapel_guru' => 'required|string|max:255',
            'kategori' => 'required|in:' . implode(',', array_map(fn($k) => str_replace(',', '', $k), array_keys(self::KATEGORI))),
            'nama_arsip' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:2000',
            'files' => 'required|array|min:1|max:10',
            'files.*' => 'file|max:10240|mimes:pdf,jpg,jpeg,png,webp,docx,xlsx',
            'pin' => 'required|string',
        ], [
            'files.required' => 'Pilih minimal satu file.',
            'files.*.max' => 'Ukuran tiap file maksimal 10 MB.',
            'files.*.mimes' => 'Format file harus PDF, JPG, PNG, WEBP, DOCX, atau XLSX.',
        ]);

        if (!hash_equals($pin, trim($data['pin']))) {
            return back()->withInput($request->except('pin'))->withErrors(['pin' => 'PIN guru salah.']);
        }

        // Jenis ditentukan dari kategori DAN isi file: ada foto/video -> dokumentasi.
        $jenis = self::KATEGORI[$data['kategori']];
        $kategoriFile = [];
        foreach ($request->file('files') as $i => $f) {
            $ext = strtolower($f->getClientOriginalExtension() ?: pathinfo($f->getClientOriginalName(), PATHINFO_EXTENSION));
            $mime = strtolower((string) $f->getMimeType());
            $k = ArsipFile::kategoriDariEkstensi($ext);
            if ($k === 'dokumen' && str_starts_with($mime, 'image/')) $k = 'foto';
            if ($k === 'dokumen' && str_starts_with($mime, 'video/')) $k = 'video';
            $kategoriFile[$i] = $k === 'dokumen' ? 'file' : $k;
            if ($k !== 'dokumen') $jenis = 'dokumentasi';
        }

        $ket = trim(
            'Dikirim oleh: ' . $data['nama_guru'] . ' (' . $data['unit_guru'] . ', ' . $data['mapel_guru'] . ')'
            . '. Kategori: ' . $data['kategori']
            . ($data['keterangan'] ? '. ' . $data['keterangan'] : '')
        );

        $arsip = Arsip::create([
            'nama_arsip' => $data['nama_arsip'],
            'jenis' => $jenis,
            'tanggal' => $data['tanggal'],
            'keterangan' => $ket,
            'nama_guru' => $data['nama_guru'],
            'unit_guru' => $data['unit_guru'],
            'mapel_guru' => $data['mapel_guru'],
            'kategori_kirim' => $data['kategori'],
            'sumber' => 'portal-guru',
        ]);

        $driveFiles = [];
        $maxDrive = (int) config('arsip_drive.max_bytes', 25 * 1024 * 1024);
        $stamp = date('Ymd_His');
        $uploads = [];

        foreach ($request->file('files') as $i => $file) {
            $path = $file->store('arsip/' . $jenis, 'public');
            ArsipFile::create([
                'arsip_id' => $arsip->id,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'tipe_file' => $file->getClientOriginalExtension(),
                'ukuran' => $file->getSize(),
            ]);

            $uploads[] = [$file, $kategoriFile[$i]];
            if ($file->getSize() <= $maxDrive) {
                $name = $stamp . '_' . $file->getClientOriginalName();
                $driveFiles[] = [
                    'nama_file' => $name,
                    'name' => $name,
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'ekstensi' => strtolower($file->getClientOriginalExtension()),
                    'kategori' => $kategoriFile[$i],
                    'base64' => base64_encode(file_get_contents($file->getRealPath())),
                ];
            }
        }

        // Spreadsheet + Drive lewat Google Apps Script (format sama dengan form admin)
        $payload = [
            'tipe' => 'arsip',
            'tanggal' => (string) $arsip->tanggal,
            'jenis' => $jenis,
            'nama_arsip' => $arsip->nama_arsip,
            'keterangan' => $ket,
            'nama_guru' => $data['nama_guru'],
            'unit' => $data['unit_guru'],
            'mapel' => $data['mapel_guru'],
            'kategori' => $data['kategori'],
            'kategori_file' => array_values(array_unique($kategoriFile)),
            'sumber' => 'portal-guru',
            'jumlah_file' => count($driveFiles),
            'files' => $driveFiles,
        ];

        // Data sudah aman di database. Panggilan ke Google (bisa >10 detik) dijalankan
        // setelah respons dikirim agar browser guru tidak menunggu / timeout.
        ignore_user_abort(true);
        @set_time_limit(180);
        $meta = ['nama_arsip' => $arsip->nama_arsip, 'tanggal' => (string) $arsip->tanggal, 'keterangan' => $ket];
        app()->terminating(function () use ($payload, $uploads, $jenis, $meta) {
            // Satu upload per file ke Drive dengan kategori foto/video/file (menentukan folder Drive)
            foreach ($uploads as [$file, $kat]) {
                GoogleDriveScriptService::uploadFile($file, $jenis, $meta + ['kategori' => $kat]);
            }
            GoogleSheetService::kirim($payload);
        });

        $response = redirect()->route('kirim-arsip')->with('success', 'Dokumen berhasil dikirim dan tersimpan di arsip. Terima kasih, ' . $data['nama_guru'] . '.');
        $response->headers->set('Content-Length', (string) strlen((string) $response->getContent()));
        $response->headers->set('Connection', 'close');

        return $response;
    }
}
