<?php
namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Services\GoogleDriveScriptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller {
    public function index(Request $request) {
        $jenis = $request->query('jenis', 'dokumentasi');
        if (!in_array($jenis, ['dokumentasi', 'file', 'sarana'])) {
            $jenis = 'dokumentasi';
        }

        $daftarKelas = ['I', 'II', 'III', 'IV', 'V', 'VI'];
        $kelas = strtoupper($request->query('kelas', 'I'));
        if (!in_array($kelas, $daftarKelas)) {
            $kelas = 'I';
        }

        $query = Arsip::withCount('files')->with('files:id,arsip_id,path_file,tipe_file')
            ->where('jenis', $jenis)
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($jenis === 'sarana') {
            $query->where('kelas', $kelas);
        }

        $arsips = $query->get();

        return view('arsip.index', compact('arsips', 'jenis', 'kelas', 'daftarKelas'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_arsip' => 'required|string|max:255',
            'jenis' => 'required|in:dokumentasi,file,sarana',
            'kelas' => 'nullable|in:I,II,III,IV,V,VI',
            'kategori_arsip' => ['nullable', \Illuminate\Validation\Rule::in(\App\Support\KategoriArsip::nama())],
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'files.*' => 'required|file|max:2097152',
        ]);

        $arsip = Arsip::create([
            'nama_arsip' => $request->nama_arsip,
            'jenis' => $request->jenis,
            'kelas' => $request->jenis === 'sarana' ? $request->kelas : null,
            'kategori_kirim' => $request->jenis === 'sarana' ? null : $request->kategori_arsip,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('arsip/' . $request->jenis, 'public');
GoogleDriveScriptService::uploadFile($file, $request->jenis, [
                    'kelas'      => $arsip->kelas,
                    'kategori_arsip' => $arsip->kategori_kirim,
                    'nama_arsip' => $arsip->nama_arsip,
                    'tanggal'    => (string) $arsip->tanggal,
                    'keterangan' => $arsip->keterangan,
                ]);

                                ArsipFile::create([
                    'arsip_id' => $arsip->id,
                    'nama_file' => $file->getClientOriginalName(),
                        'name'      => date('Ymd_His') . '_' . $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $file->getClientOriginalExtension(),
                    'ukuran' => $file->getSize(),
                ]);
            }
        }

        $params = ['jenis' => $request->jenis];
        if ($request->jenis === 'sarana' && $request->kelas) {
            $params['kelas'] = $request->kelas;
        }

        $driveFiles = [];
        $maxDriveBytes = 25 * 1024 * 1024; // 25 MB (batas aman Apps Script)

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file->getSize() <= $maxDriveBytes) {
                    $driveFiles[] = [
                        'nama_file' => date('Ymd_His') . '_' . $file->getClientOriginalName(),
                        'name'      => date('Ymd_His') . '_' . $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                        'base64'    => base64_encode(file_get_contents($file->getRealPath())),
                    ];
                }
            }
        }

        \App\Services\GoogleSheetService::kirim([
            'tipe'        => 'arsip',
            'tanggal'     => $arsip->tanggal,
            'jenis'       => $arsip->jenis . ($arsip->kelas ? ' - Kelas ' . $arsip->kelas : ''),
            'nama_arsip'  => $arsip->nama_arsip,
            'kategori_arsip' => $arsip->kategori_kirim,
            'keterangan'  => $arsip->keterangan ?? '',
            'jumlah_file' => $request->hasFile('files') ? count($request->file('files')) : 0,
            'files'       => $driveFiles,
        ]);

        return redirect()->route('arsip.index', $params)
            ->with('success', 'Arsip berhasil disimpan!');
    }

    public function show(Arsip $arsip) {
        $arsip->load('files');
        return view('arsip.show', compact('arsip'));
    }

    public function destroy(\Illuminate\Http\Request $request, Arsip $arsip) {
        $jenis = $arsip->jenis;
        $kelas = $arsip->kelas;

        foreach ($arsip->files as $f) {
            if (Storage::disk('public')->exists($f->path_file)) {
                Storage::disk('public')->delete($f->path_file);
            }
        }
                // Kirim perintah hapus ke Google Spreadsheet
        \App\Services\GoogleSheetService::kirim([
            'action'     => 'hapus',
            'tipe'       => 'arsip',
            'tanggal'    => $arsip->tanggal,
            'nama_arsip' => $arsip->nama_arsip,
        ]);

        $arsip->delete();

        $params = ['jenis' => $jenis];
        if ($jenis === 'sarana' && $kelas) {
            $params['kelas'] = $kelas;
        }

        $driveFiles = [];
        $maxDriveBytes = 25 * 1024 * 1024; // 25 MB (batas aman Apps Script)

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file->getSize() <= $maxDriveBytes) {
                    $driveFiles[] = [
                        'nama_file' => date('Ymd_His') . '_' . $file->getClientOriginalName(),
                        'name'      => date('Ymd_His') . '_' . $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                        'base64'    => base64_encode(file_get_contents($file->getRealPath())),
                    ];
                }
            }
        }

        \App\Services\GoogleSheetService::kirim([
            'tipe'        => 'arsip',
            'tanggal'     => $arsip->tanggal,
            'jenis'       => $arsip->jenis . ($arsip->kelas ? ' - Kelas ' . $arsip->kelas : ''),
            'nama_arsip'  => $arsip->nama_arsip,
            'keterangan'  => $arsip->keterangan ?? '',
            'jumlah_file' => $request->hasFile('files') ? count($request->file('files')) : 0,
            'files'       => $driveFiles,
        ]);

        return redirect()->route('arsip.index', $params)
            ->with('success', 'Arsip berhasil dihapus!');
    }
}