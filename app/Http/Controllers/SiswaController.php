<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->get('kelas', 'semua');
        $cari = trim((string) $request->get('cari', ''));

        $query = Siswa::orderBy('kelas')->orderBy('nama_siswa');

        if ($kelas !== 'semua' && !empty($kelas)) {
            $query->where('kelas', $kelas);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_siswa', 'like', "%{$cari}%")
                  ->orWhere('nis', 'like', "%{$cari}%");
            });
        }

        $siswas = $query->get();
        $daftarKelas = ['I', 'II', 'III', 'IV', 'V', 'VI'];

        return view('siswa.index', compact('siswas', 'kelas', 'cari', 'daftarKelas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:50|unique:siswas,nis',
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'required|in:I,II,III,IV,V,VI',
        ]);

        Siswa::create($data);

        return redirect()->route('siswa.index', ['kelas' => $data['kelas']])
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:50|unique:siswas,nis,' . $siswa->id,
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'required|in:I,II,III,IV,V,VI',
        ]);

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}