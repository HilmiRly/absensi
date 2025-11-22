<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Absensi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="font-semibold text-lg">
                        Mengedit Absensi untuk: {{ $absensi->user->name ?? 'User Tidak Ditemukan' }}
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Tanggal: {{ Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d F Y') }}
                    </p>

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

                    <form method="POST" action="{{ route('admin.absensi.update', $absensi->id) }}">
                        @csrf
                        @method('PUT') 

                        <!-- Status -->
                        <div style="margin-bottom: 1rem;">
                            <label for="status" style="display: block; font-weight: 500; margin-bottom: 0.5rem;">Status Absensi</label>
                            <select name="status" id="status" required style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status', $absensi->status) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jam Masuk (KOMENTAR SALAH SUDAH DIHAPUS) -->
                        <div style="margin-bottom: 1rem;">
                            <label for="jam_masuk" style="display: block; font-weight: 500; margin-bottom: 0.5rem;">Jam Masuk</label>
                            <input id="jam_masuk" 
                                   type="time" 
                                   name="jam_masuk" 
                                   value="{{ old('jam_masuk', $absensi->jam_masuk) }}" 
                                   step="1" 
                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                            <small style="color: #666;">Kosongkan jika Karyawan Izin atau Sakit.</small>
                        </div>

                        <!-- Jam Pulang (KOMENTAR SALAH SUDAH DIHAPUS) -->
                        <div style="margin-bottom: 1rem;">
                            <label for="jam_pulang" style="display: block; font-weight: 500; margin-bottom: 0.5rem;">Jam Pulang</label>
                            <input id="jam_pulang" 
                                   type="time" 
                                   name="jam_pulang" 
                                   value="{{ old('jam_pulang', $absensi->jam_pulang) }}" 
                                   step="1" 
                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #ddd; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                            <small style="color: #666;">Kosongkan jika Karyawan belum pulang.</small>
                        </div>

                        <div style="text-align: right; margin-top: 20px;">
                            <a href="{{ route('admin.absensi.index') }}" 
                               style="background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px; font-size: 14px;">
                                Batal
                            </a>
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