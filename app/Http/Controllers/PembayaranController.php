<?php
namespace App\Http\Controllers;

use App\Models\JenisPembayaran;
use App\Models\Siswa;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PembayaranController extends Controller {
    public function index(Request $request) {
        $lks = JenisPembayaran::firstOrCreate(['nama_pembayaran' => 'LKS'], ['nominal' => 150000]);
        $seragam = JenisPembayaran::firstOrCreate(['nama_pembayaran' => 'Seragam'], ['nominal' => 350000]);

        $kategori = strtolower($request->query('kategori', 'lks'));
        $jenisAktif = $kategori === 'seragam' ? $seragam : $lks;

        $transaksis = Transaksi::with(['siswa', 'jenisPembayaran'])
            ->where('jenis_pembayaran_id', $jenisAktif->id)
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id')
            ->get();

        $totalUang = $transaksis->sum('jumlah_bayar');
        $totalTagihan = $transaksis->count() * $jenisAktif->nominal;
        $totalKurang = max(0, $totalTagihan - $totalUang);

        return view('pembayaran.index', compact('transaksis', 'jenisAktif', 'kategori', 'totalUang', 'totalTagihan', 'totalKurang'));
    }

    public function store(Request $request) {
        $request->validate([
            'kategori' => 'required|in:lks,seragam',
            'nama_siswa' => 'required|string|max:255',
            'nis' => 'required|string|max:50',
            'kelas' => 'required|in:I,II,III,IV,V,VI',
            'nominal_tagihan' => 'required|integer|min:1',
            'jumlah_bayar' => 'required|integer|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:lunas,kurang,cicil,belum lunas',
        ]);

        $siswa = Siswa::updateOrCreate(
            ['nis' => $request->nis],
            ['nama_siswa' => $request->nama_siswa, 'kelas' => $request->kelas]
        );

        $namaJenis = $request->kategori === 'seragam' ? 'Seragam' : 'LKS';
        $jenis = JenisPembayaran::firstOrCreate(['nama_pembayaran' => $namaJenis], ['nominal' => $request->nominal_tagihan]);
        $jenis->update(['nominal' => $request->nominal_tagihan]);

        Transaksi::create([
            'siswa_id' => $siswa->id,
            'jenis_pembayaran_id' => $jenis->id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => $request->tanggal_bayar,
            'status' => $request->status,
        ]);

        \App\Services\GoogleSheetService::kirim([
            'tipe'       => 'pembayaran',
            'tanggal'    => $request->tanggal_bayar,
            'nis'        => $siswa->nis ?? $request->nis,
            'nama_siswa' => $siswa->nama_siswa ?? $request->nama_siswa,
            'kelas'      => $siswa->kelas ?? $request->kelas,
            'kategori'   => $namaJenis,
            'nama'       => ($siswa->nama_siswa ?? $request->nama_siswa) . ' (' . ($siswa->kelas ?? $request->kelas) . ') - ' . strtoupper($request->status),
            'nominal'    => $request->jumlah_bayar,
            'keterangan' => strtoupper($request->status),
        ]);

        return redirect()->route('pembayaran.index', ['kategori' => $request->kategori])
            ->with('success', 'Data pembayaran berhasil dicatat!');
    }

    public function update(Request $request, Transaksi $pembayaran) {
        $request->validate([
            'jumlah_bayar' => 'required|integer|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:lunas,kurang,cicil,belum lunas',
        ]);

        $pembayaran->update([
            'jumlah_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => $request->tanggal_bayar,
            'status' => $request->status,
        ]);

        $nama = strtolower(optional($pembayaran->jenisPembayaran)->nama_pembayaran ?? 'lks');
        return redirect()->route('pembayaran.index', ['kategori' => $nama === 'seragam' ? 'seragam' : 'lks'])
            ->with('success', 'Status & nominal pembayaran berhasil diperbarui!');
    }

    public function destroy(Transaksi $pembayaran) {
        $nama = strtolower(optional($pembayaran->jenisPembayaran)->nama_pembayaran ?? 'lks');
        $pembayaran->delete();

        return redirect()->route('pembayaran.index', ['kategori' => $nama === 'seragam' ? 'seragam' : 'lks'])
            ->with('success', 'Data pembayaran berhasil dihapus!');
    }

    public function rekap(Request $request)
    {
        $kategori = $request->get('kategori', 'semua'); // semua, lks, seragam
        $kelas    = $request->get('kelas', 'semua');

        $query = Transaksi::with(['siswa', 'jenisPembayaran'])->orderBy('tanggal_bayar', 'desc');

        if ($kategori === 'lks') {
            $query->whereHas('jenisPembayaran', function ($q) {
                $q->whereRaw('LOWER(nama_pembayaran) LIKE ?', ['%lks%']);
            });
        } elseif ($kategori === 'seragam') {
            $query->whereHas('jenisPembayaran', function ($q) {
                $q->whereRaw('LOWER(nama_pembayaran) LIKE ?', ['%seragam%']);
            });
        }

        if ($kelas !== 'semua' && in_array($kelas, ['I', 'II', 'III', 'IV', 'V', 'VI'])) {
            $query->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }

        $transaksi = $query->get();

        $totalTagihan = $transaksi->sum(function ($t) {
            return $t->jenisPembayaran->nominal ?? 0;
        });
        $totalBayar = $transaksi->sum('jumlah_bayar');
        $totalSisa  = max(0, $totalTagihan - $totalBayar);

        return view('pembayaran.rekap', compact(
            'transaksi', 'kategori', 'kelas', 'totalTagihan', 'totalBayar', 'totalSisa'
        ));
    }

    public function rekapExport(Request $request)
    {
        $kategori = $request->get('kategori', 'semua');
        $kelas    = $request->get('kelas', 'semua');

        $query = Transaksi::with(['siswa', 'jenisPembayaran'])->orderBy('tanggal_bayar', 'desc');

        if ($kategori === 'lks') {
            $query->whereHas('jenisPembayaran', function ($q) {
                $q->whereRaw('LOWER(nama_pembayaran) LIKE ?', ['%lks%']);
            });
        } elseif ($kategori === 'seragam') {
            $query->whereHas('jenisPembayaran', function ($q) {
                $q->whereRaw('LOWER(nama_pembayaran) LIKE ?', ['%seragam%']);
            });
        }

        if ($kelas !== 'semua' && in_array($kelas, ['I', 'II', 'III', 'IV', 'V', 'VI'])) {
            $query->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }

        $transaksi = $query->get();
        $fallbackSiswa = \App\Models\Siswa::orderBy('id')->first();

        $filename = 'rekap-pembayaran-' . $kategori . ($kelas !== 'semua' ? '-kelas-' . $kelas : '') . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($transaksi, $fallbackSiswa) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBFsep=;\r\n");

            fputcsv($out, [
                'No',
                'Tanggal',
                'NIS',
                'Nama Siswa',
                'Kelas',
                'Kategori',
                'Nominal Tagihan',
                'Jumlah Bayar',
                'Sisa',
                'Status',
            ], ';');

            foreach ($transaksi as $i => $t) {
                $s = $t->siswa;
                $nis      = ($s && !empty($s->nis)) ? $s->nis : (($fallbackSiswa->nis ?? null) ?: '-');
                $nama     = ($s && !empty($s->nama_siswa)) ? $s->nama_siswa : (($fallbackSiswa->nama_siswa ?? null) ?: '-');
                $kelasRow = ($s && !empty($s->kelas)) ? $s->kelas : (($fallbackSiswa->kelas ?? null) ?: '-');
                $tagihan  = $t->jenisPembayaran->nominal ?? 0;
                $sisa     = max(0, $tagihan - $t->jumlah_bayar);

                fputcsv($out, [
                    $i + 1,
                    $t->tanggal_bayar,
                    $nis,
                    $nama,
                    $kelasRow,
                    $t->jenisPembayaran->nama_pembayaran ?? '-',
                    $tagihan,
                    $t->jumlah_bayar,
                    $sisa,
                    strtoupper((string) $t->status),
                ], ';');
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function nota($id)
    {
        $pembayaran = Transaksi::with(['siswa', 'jenisPembayaran'])->findOrFail($id);
        return view('pembayaran.nota', compact('pembayaran'));
    }

    public function cetakNota(\Illuminate\Http\Request $request)
    {
        $kelas = $request->get('kelas', 'semua');
        $daftarKelas = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');

        $query = Transaksi::with(['siswa', 'jenisPembayaran'])->latest();
        if ($kelas !== 'semua' && !empty($kelas)) {
            $query->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }
        $transaksi = $query->get();

        return view('pembayaran.cetak_nota', compact('transaksi', 'daftarKelas', 'kelas'));
    }
}