<!-- resources/views/absensi/create.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Isi Absensi Hari Ini') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="font-semibold text-lg">Absensi Tanggal: {{ Carbon\Carbon::now('Asia/Jakarta')->format('d F Y') }}</h3>

                    <!-- Tampilkan Notifikasi (jika ada) -->
                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-top: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-top: 15px;">
                            {{ session('error') }}
                        </div>
                    @endif


                    <!--
                        LOGIKA UTAMA DIMULAI DI SINI
                        $absensiHariIni didapat dari AbsensiController@create
                    -->

                    @if ($absensiHariIni)
                        
                        <!-- JIKA SUDAH ABSEN (Data $absensiHariIni ADA) -->

                        @if ($absensiHariIni->status == 'Hadir')
                            
                            <!-- 1. Jika statusnya 'Hadir' -->
                            <div class="mt-4 p-4 bg-gray-100 rounded-md">
                                <p class="font-semibold">Anda sudah melakukan presensi masuk hari ini.</p>
                                <p>Jam Masuk: <strong>{{ $absensiHariIni->jam_masuk }}</strong></p>
                            </div>

                            @if ($absensiHariIni->jam_pulang)
                                
                                <!-- 1a. Jika 'jam_pulang' SUDAH ADA -->
                                <div class="mt-4 p-4 bg-green-100 text-green-800 rounded-md">
                                    <p class="font-semibold">Anda sudah melakukan presensi pulang hari ini.</p>
                                    <p>Jam Pulang: <strong>{{ $absensiHariIni->jam_pulang }}</strong></p>
                                </div>
                            
                            @else

                                <!-- 1b. Jika 'jam_pulang' BELUM ADA (Tampilkan tombol Pulang) -->
                                <form method="POST" action="{{ route('absensi.checkout') }}" class="mt-4">
                                    @csrf
                                    <button type_submit" style="background-color: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                        Presensi Pulang
                                    </button>
                                </form>

                            @endif

                        @else

                            <!-- 2. Jika statusnya 'Sakit' atau 'Izin' -->
                            <div class="mt-4 p-4 bg-yellow-100 text-yellow-800 rounded-md">
                                <p class="font-semibold">Anda hari ini tercatat: <strong>{{ $absensiHariIni->status }}</strong></p>
                                <p>Terima kasih atas konfirmasinya.</p>
                            </div>
                        
                        @endif


                    @else

                        <!-- JIKA BELUM ABSEN (Data $absensiHariIni = null) -->

                        <p class="mt-4">Anda belum melakukan absensi hari ini. Silakan pilih salah satu opsi di bawah:</p>

                        <!-- Tombol Presensi Masuk -->
                        <form method="POST" action="{{ route('absensi.checkin') }}" style="display: inline-block; margin-top: 15px;">
                            @csrf
                            <button type="submit" style="background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                Presensi Masuk
                            </button>
                        </form>

                        <hr class="my-6">

                        <!-- Form untuk Izin atau Sakit -->
                        <h4 class="font-semibold text-lg">Form Izin / Sakit</h4>
                        <p>Jika Anda tidak bisa hadir karena Sakit atau Izin, silakan isi form di bawah dan lampirkan bukti (misal: surat dokter).</p>
                        
                        <form method="POST" action="{{ route('absensi.izinsakit') }}" enctype="multipart/form-data" class="mt-4 border p-4 rounded-md">
                            @csrf
                            
                            <!-- Pilihan Status -->
                            <div class="mt-4">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">Pilih Status...</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Izin">Izin</option>
                                </select>
                            </div>

                            <!-- Upload Bukti -->
                            <div class="mt-4">
                                <label for="bukti">Upload Bukti (Wajib)</label>
                                <input id="bukti" class="block mt-1 w-full" type="file" name="bukti" required />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" style="background-color: #ffc107; color: black; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                    Kirim Pengajuan
                                </button>
                            </div>
                        </form>

                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>