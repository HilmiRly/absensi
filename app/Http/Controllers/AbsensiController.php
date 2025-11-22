<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Setting; // <-- 1. KITA TAMBAHKAN IMPORT MODEL SETTING
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    /**
     * Menampilkan dashboard karyawan.
     */
    public function dashboard()
    {
        return view('dashboard_karyawan');
    }

    /**
     * Menampilkan halaman 'Isi Absensi' (create).
     */
    public function create()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $userId = Auth::id();

        $absensiHariIni = Absensi::where('user_id', $userId)
                                 ->where('tanggal_absensi', $today)
                                 ->first();
        
        return view('absensi.create', compact('absensiHariIni'));
    }

    /**
     * Menampilkan halaman Riwayat Absensi milik user.
     */
    public function index()
    {
        $userId = Auth::id();
        $absensi = Absensi::where('user_id', $userId)
                          ->orderBy('tanggal_absensi', 'desc')
                          ->paginate(10); 

        return view('absensi.riwayat', compact('absensi'));
    }


    /**
     * Menyimpan data presensi masuk (Check-in).
     * INI FUNGSI YANG KITA UBAH
     */
    public function storeCheckIn(Request $request)
    {
        // Set zona waktu kita
        $zonaWaktu = 'Asia/Jakarta';
        $today = Carbon::now($zonaWaktu)->toDateString();
        $currentTime = Carbon::now($zonaWaktu);
        $userId = Auth::id();

        // 1. Cek apakah user sudah absen hari ini
        $absensiHariIni = Absensi::where('user_id', $userId)
                                 ->where('tanggal_absensi', $today)
                                 ->first();

        if ($absensiHariIni) {
            return redirect()->route('absensi.create')->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        // 2. LOGIKA BARU: Ambil jam masuk kantor dari database
        $pengaturan = Setting::first();
        // Ubah string '08:00:00' menjadi objek Carbon (waktu)
        $jamMasukKantor = Carbon::parse($pengaturan->jam_masuk_kantor, $zonaWaktu);

        // 3. LOGIKA BARU: Tentukan Status (Hadir atau Terlambat)
        $status = 'Hadir'; // Default
        if ($currentTime->isAfter($jamMasukKantor)) {
            // Jika jam sekarang lebih lambat dari jam masuk kantor
            $status = 'Terlambat';
        }

        // 4. Buat data absensi baru dengan status yang benar
        Absensi::create([
            'user_id' => $userId,
            'tanggal_absensi' => $today,
            'jam_masuk' => $currentTime->toTimeString(), // Simpan hanya waktunya
            'status' => $status, // Simpan 'Hadir' atau 'Terlambat'
        ]);

        // Kirim pesan sukses berdasarkan status
        $pesanSukses = 'Berhasil melakukan presensi masuk. Status Anda: ' . $status;
        return redirect()->route('absensi.create')->with('success', $pesanSukses);
    }

    /**
     * Menyimpan data presensi pulang (Check-out).
     * (Tidak ada perubahan di fungsi ini)
     */
    public function storeCheckOut(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $currentTime = Carbon::now('Asia/Jakarta')->toTimeString();
        $userId = Auth::id();

        $absensiHariIni = Absensi::where('user_id', $userId)
                                 ->where('tanggal_absensi', $today)
                                 ->first();

        if (!$absensiHariIni) {
            return redirect()->route('absensi.create')->with('error', 'Anda belum melakukan presensi masuk hari ini.');
        }

        if ($absensiHariIni->jam_pulang) {
            return redirect()->route('absensi.create')->with('error', 'Anda sudah melakukan presensi pulang hari ini.');
        }

        $absensiHariIni->update([
            'jam_pulang' => $currentTime
        ]);

        return redirect()->route('absensi.create')->with('success', 'Berhasil melakukan presensi pulang.');
    }

    /**
     * Menyimpan data Izin atau Sakit (beserta bukti).
     * (Tidak ada perubahan di fungsi ini)
     */
    public function storeIzinSakit(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $userId = Auth::id();

        $request->validate([
            'status' => 'required|in:Sakit,Izin',
            'bukti' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $absensiHariIni = Absensi::where('user_id', $userId)
                                 ->where('tanggal_absensi', $today)
                                 ->first();

        if ($absensiHariIni) {
            return redirect()->route('absensi.create')->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        // Logika simpan file (sudah kita perbaiki)
        $file = $request->file('bukti');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $folderTujuan = 'bukti_absensi';
        $file->move(public_path($folderTujuan), $fileName);
        $pathBukti = $folderTujuan . '/' . $fileName;

        Absensi::create([
            'user_id' => $userId,
            'tanggal_absensi' => $today,
            'jam_masuk' => null,
            'jam_pulang' => null,
            'status' => $request->status,
            'bukti' => $pathBukti,
        ]);

        return redirect()->route('absensi.create')->with('success', 'Pengajuan ' . $request->status . ' berhasil dikirim.');
    }
}