<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Jam Kantor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <p class="mb-4">Atur jam masuk dan jam pulang kantor. Pengaturan ini akan menentukan status "Terlambat" pada absensi karyawan.</p>

                    <!-- Notifikasi Sukses -->
                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; border-color: #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Notifikasi Error Validasi -->
                    @if ($errors->any())
                        <div style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            <strong>Whoops!</strong> Ada kesalahan:<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Pengaturan -->
                    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
                        @csrf
                        @method('PATCH')

                        <!-- Jam Masuk -->
                        <div style="margin-bottom: 1rem;">
                            <label for="jam_masuk_kantor" style="display: block; font-weight: 500; margin-bottom: 0.5rem;">Jam Masuk Kantor</label>
                            <input id="jam_masuk_kantor" 
                                   type="time" 
                                   name="jam_masuk_kantor" 
                                   value="{{ old('jam_masuk_kantor', $setting->jam_masuk_kantor) }}" 
                                   required 
                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                        </div>

                        <!-- Jam Pulang -->
                        <div style="margin-bottom: 1rem;">
                            <label for="jam_pulang_kantor" style="display: block; font-weight: 500; margin-bottom: 0.5rem;">Jam Pulang Kantor</label>
                            <input id="jam_pulang_kantor" 
                                   type="time" 
                                   name="jam_pulang_kantor" 
                                   value="{{ old('jam_pulang_kantor', $setting->jam_pulang_kantor) }}" 
                                   required 
                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                        </div>

                        <!-- Tombol Simpan -->
                        <div style="text-align: right; margin-top: 20px;">
                            <button type="submit" 
                                    style="background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>