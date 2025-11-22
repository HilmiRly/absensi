<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting; // Import model Setting

class SettingController extends Controller
{
    /**
     * Menampilkan halaman form untuk edit pengaturan.
     */
    public function edit()
    {
        // Kita tahu hanya ada 1 baris data di tabel settings,
        // jadi kita ambil saja data baris pertama (atau ID 1)
        $setting = Setting::first(); 

        return view('admin.pengaturan.edit', compact('setting'));
    }

    /**
     * Menyimpan perubahan pengaturan.
     */
    public function update(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'jam_masuk_kantor' => 'required|date_format:H:i', // Format harus Jam:Menit
            'jam_pulang_kantor' => 'required|date_format:H:i',
        ]);

        // 2. Cari data pengaturan (lagi)
        $setting = Setting::first();

        // 3. Update data
        $setting->update([
            'jam_masuk_kantor' => $request->jam_masuk_kantor,
            'jam_pulang_kantor' => $request->jam_pulang_kantor,
        ]);

        // 4. Kembali ke halaman yang sama dengan pesan sukses
        return redirect()->route('admin.pengaturan.edit')
                         ->with('success', 'Pengaturan jam berhasil diperbarui.');
    }
}