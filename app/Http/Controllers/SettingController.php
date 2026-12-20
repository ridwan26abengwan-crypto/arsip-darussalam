<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller {
    public function index() {
        $appName = Setting::getValue('app_name', 'ARSIP DARUSSALAM');
        $appLogo = Setting::getValue('app_logo');
        $schoolAddress = Setting::getValue('school_address', '');
        $user = Auth::user();

        $portal = [
            'aktif' => \App\Support\PortalGuru::aktif(),
            'judul' => \App\Support\PortalGuru::judul(),
            'subjudul' => \App\Support\PortalGuru::subjudul(),
            'sukses' => \App\Support\PortalGuru::pesanSukses(),
            'unit' => implode("\n", \App\Support\PortalGuru::units()),
            'kategori' => \App\Support\KategoriArsip::keTeks(),
            'url' => url('/kirim-arsip'),
        ];

        return view('setting.index', compact('appName', 'appLogo', 'schoolAddress', 'user', 'portal'));
    }

    public function update(Request $request) {
        $request->validate([
            'app_name' => 'required|string|max:100',
            'school_address' => 'nullable|string|max:500',
            'app_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        Setting::setValue('app_name', $request->app_name);
        Setting::setValue('school_address', trim((string) $request->school_address));

        if ($request->hasFile('app_logo')) {
            $oldLogo = Setting::getValue('app_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('app_logo')->store('settings', 'public');
            Setting::setValue('app_logo', $path);
        }

        return redirect()->route('setting.index')
            ->with('success', 'Pengaturan aplikasi, alamat sekolah & logo berhasil disimpan!');
    }

    public function updatePortal(Request $request) {
        $request->validate([
            'portal_judul' => 'required|string|max:150',
            'portal_subjudul' => 'nullable|string|max:400',
            'portal_sukses' => 'nullable|string|max:200',
            'portal_unit' => 'required|string|max:2000',
            'portal_kategori' => 'nullable|string|max:5000',
        ]);

        Setting::setValue('portal_aktif', $request->boolean('portal_aktif') ? '1' : '0');
        Setting::setValue('portal_judul', trim($request->portal_judul));
        Setting::setValue('portal_subjudul', trim((string) $request->portal_subjudul));
        Setting::setValue('portal_sukses', trim((string) $request->portal_sukses));
        Setting::setValue('portal_unit', implode("\n", \App\Support\PortalGuru::baris($request->portal_unit)));
        // Kosong = kembali ke daftar default (config/kategori_arsip.php)
        Setting::setValue('kategori_arsip_custom', implode("\n", \App\Support\PortalGuru::baris((string) $request->portal_kategori)));

        return redirect()->route('setting.index', ['#portal-guru'])
            ->with('success_portal', 'Pengaturan halaman guru berhasil disimpan!');
    }

    public function updateAccount(Request $request) {
        $user = Auth::user();

        $rules = [
            'name' => 'required|string|max:100',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
        ];

        if ($request->filled('new_password')) {
            $rules['current_password'] = 'required|string';
            $rules['new_password'] = 'required|string|min:6|confirmed';
        }

        $request->validate($rules, [
            'username.unique' => 'Username tersebut sudah digunakan.',
            'current_password.required' => 'Masukkan password lama untuk mengganti password baru.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama yang Anda masukkan salah!'])->withInput();
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->name = $request->name;
        $user->username = $request->username;
        $user->save();

        return redirect()->route('setting.index')
            ->with('success_account', 'Username / Password Admin berhasil diperbarui!');
    }
}