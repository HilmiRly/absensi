<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Halo, {{ Auth::user()->name }}!</p>
                    <p>Kamu login sebagai: <strong>karyawan</strong></p>
                    
                    <!-- ============================================== -->
                    <!-- == BAGIAN MENU YANG DIPERBARUI (MENJADI TOMBOL) == -->
                    <!-- ============================================== -->
                    
                    <h3 class="font-semibold text-lg mt-6 mb-3">Menu Karyawan:</h3>
                    
                    <!-- Tombol 1: Isi Absensi (Hijau) -->
                    <a href="{{ route('absensi.create') }}" 
                       style="display: inline-block; 
                              background-color: #28a745; 
                              color: white; 
                              padding: 6px 10px;
                              margin-top: 10px; 
                              margin-bottom: 8px; 
                              text-decoration: none; 
                              border-radius: 8px; 
                              font-weight: 400; 
                              box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                              transition: transform 0.2s;">
                        Isi Absensi Hari Iniㅤㅤㅤㅤ
                    </a>
                    <br>
                    <!-- Tombol 2: Riwayat Absensi (Oranye) -->
                    <a href="{{ route('absensi.riwayat') }}" 
                       style="display: inline-block; 
                              background-color: #fd7e14; 
                              color: white; 
                              padding: 6px 10px; 
                              margin-bottom: 12px; 
                              text-decoration: none; 
                              border-radius: 8px; 
                              font-weight: 400; 
                              box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                              transition: transform 0.2s;">
                        Lihat Riwayat Absensi Saya
                    </a>

                    <!-- ============================================== -->
                    <!-- == AKHIR DARI BAGIAN YANG DIPERBARUI == -->
                    <!-- ============================================== -->

                </div>
            </div>
        </div>
    </div>
</x-app-layout>