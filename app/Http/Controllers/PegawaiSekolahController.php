<?php

namespace App\Http\Controllers;

use App\Models\PegawaiSekolah;
use App\Models\Setting;
use Illuminate\Http\Request;

class PegawaiSekolahController extends Controller
{
    public function index(Request $request)
    {
        $appName = Setting::getValue('app_name', 'ARSIP DARUSSALAM');
        $filterJabatan = $request->get('jabatan', 'semua');
        $daftarKelas = ['I', 'II', 'III', 'IV', 'V', 'VI'];

        $query = PegawaiSekolah::orderByRaw("FIELD(jabatan, 'Kepala Sekolah', 'Bendahara', 'Guru')")->orderBy('kelas')->orderBy('nama');
        if (in_array($filterJabatan, ['Kepala Sekolah', 'Bendahara', 'Guru'])) {
            $query->where('jabatan', $filterJabatan);
        }

        $pegawai = $query->get();
        $kepalaSekolah = PegawaiSekolah::where('jabatan', 'Kepala Sekolah')->where('aktif', true)->first();
        $bendahara = PegawaiSekolah::where('jabatan', 'Bendahara')->where('aktif', true)->first();

        return view('pegawai.index', compact('appName', 'pegawai', 'filterJabatan', 'daftarKelas', 'kepalaSekolah', 'bendahara'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'nip' => 'nullable|string|max:60',
            'jabatan' => 'required|in:Kepala Sekolah,Bendahara,Guru',
            'kelas' => 'nullable|required_if:jabatan,Guru|in:I,II,III,IV,V,VI',
            'no_hp' => 'nullable|string|max:30',
        ], [
            'kelas.required_if' => 'Pilih Guru Kelas (I–VI) terlebih dahulu untuk jabatan Guru.',
            'kelas.in' => 'Guru Kelas harus dipilih antara kelas I sampai VI.',
        ]);

        if ($validated['jabatan'] !== 'Guru') {
            $validated['kelas'] = null;
        }

        $validated['aktif'] = true;
        PegawaiSekolah::create($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, PegawaiSekolah $pegawai)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'nip' => 'nullable|string|max:60',
            'jabatan' => 'required|in:Kepala Sekolah,Bendahara,Guru',
            'kelas' => 'nullable|required_if:jabatan,Guru|in:I,II,III,IV,V,VI',
            'no_hp' => 'nullable|string|max:30',
            'aktif' => 'nullable|boolean',
        ]);

        if ($validated['jabatan'] !== 'Guru') {
            $validated['kelas'] = null;
        }

        $validated['aktif'] = $request->has('aktif') ? (bool) $request->aktif : true;
        $pegawai->update($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai sekolah berhasil diperbarui.');
    }

    public function destroy(PegawaiSekolah $pegawai)
    {
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai sekolah berhasil dihapus.');
    }
}