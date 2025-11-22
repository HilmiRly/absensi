<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- TAMBAHKAN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Tambahkan ini
use Illuminate\Validation\Rules;     // <-- Tambahkan ini
use Illuminate\Validation\Rule; // <-- TAMBAHKAN BARIS INI
use Illuminate\Support\Facades\Auth; // <-- TAMBAHKAN BARIS INI

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    // Ambil semua data user, urutkan dari yang terbaru
    $users = User::latest()->paginate(10); // Paginate 10 user per halaman

    // Tampilkan view dan kirim data $users ke view
    return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    // Cukup tampilkan halaman view form-nya
    return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // 1. Validasi Data
    // Ini akan otomatis kembali ke form jika ada error
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'role' => ['required', 'string', 'in:admin,karyawan'], // Pastikan role-nya valid
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // 2. Buat User Baru
    // 'password' di-enkripsi (hash) sebelum disimpan
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'password' => Hash::make($request->password),
    ]);

    // 3. Arahkan kembali ke Halaman Index
    // Kita juga akan kirim "pesan sukses" (flash message)
    return redirect()->route('admin.users.index')
                     ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    // 1. Cari user di database berdasarkan ID
    $user = User::findOrFail($id); // findOrFail akan error jika user tidak ada

    // 2. Tampilkan view 'edit.blade.php' dan kirim data user tadi
    return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    // 1. Cari user yang akan di-update
    $user = User::findOrFail($id);

    // 2. Validasi Data
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required', 'string', 'email', 'max:255',
            // Pastikan email unik, KECUALI untuk user ini sendiri
            Rule::unique('users')->ignore($user->id),
        ],
        'role' => ['required', 'string', 'in:admin,karyawan'],
        // Password boleh kosong (nullable)
        'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
    ]);

    // 3. Siapkan data untuk di-update
    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
    ];

    // 4. Cek apakah admin mengisi password baru
    // Jika diisi, enkripsi dan tambahkan ke data
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    // 5. Update data user di database
    $user->update($data);

    // 6. Arahkan kembali ke halaman index dengan pesan sukses
    return redirect()->route('admin.users.index')
                     ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    // 1. Cek apakah user mencoba menghapus akunnya sendiri
    if (Auth::id() == $id) {
        return redirect()->route('admin.users.index')
                         ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
    }

    // 2. Cari user
    $user = User::findOrFail($id);

    // 3. Hapus user
    $user->delete();

    // 4. Arahkan kembali dengan pesan sukses
    return redirect()->route('admin.users.index')
                     ->with('success', 'User berhasil dihapus.');
    }
}
