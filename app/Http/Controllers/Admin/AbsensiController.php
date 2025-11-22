<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request; // <-- Pastikan ini ada

class AbsensiController extends Controller
{
    /**
     * (Sudah ada)
     * Menampilkan daftar semua absensi.
     */
    public function index()
    {
        $semua_absensi = Absensi::with('user') 
                                ->orderBy('tanggal_absensi', 'desc')
                                ->paginate(20);

        return view('admin.absensi.index', compact('semua_absensi'));
    }

    /**
     * (Sudah ada)
     * Tampilkan form untuk mengedit data absensi.
     */
    public function edit(string $id)
    {
        $absensi = Absensi::with('user')->findOrFail($id);
        $statuses = ['Hadir', 'Terlambat', 'Sakit', 'Izin'];
        return view('admin.absensi.edit', compact('absensi', 'statuses'));
    }

    /**
     * (Langkah 48)
     * Menyimpan data absensi yang sudah diedit.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validasi input
        $request->validate([
            'status' => 'required|in:Hadir,Terlambat,Sakit,Izin',
            'jam_masuk' => 'nullable|date_format:H:i:s,H:i', // Izinkan format Jam:Menit atau Jam:Menit:Detik
            'jam_pulang' => 'nullable|date_format:H:i:s,H:i',
        ]);

        // 2. Cari data absensi
        $absensi = Absensi::findOrFail($id);

        // 3. Update data
        $absensi->update([
            'status' => $request->status,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
        ]);

        // 4. Arahkan kembali ke tabel dengan pesan sukses
        return redirect()->route('admin.absensi.index')
                         ->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * (Langkah 49)
     * Menghapus data absensi.
     */
    public function destroy(string $id)
    {
        // 1. Cari data absensi
        $absensi = Absensi::findOrFail($id);
        
        // 2. Hapus data
        $absensi->delete();

        // 3. Arahkan kembali dengan pesan sukses
        return redirect()->route('admin.absensi.index')
                         ->with('success', 'Data absensi berhasil dihapus.');
    }
}