<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Halo, {{ Auth::user()->name }}!</p>
                    <p>Kamu login sebagai: <strong>admin</strong></p>
                    
                    <!-- ============================================== -->
                    <!-- == BAGIAN MENU YANG DIPERBARUI (MENJADI TOMBOL) == -->
                    <!-- ============================================== -->
                    
                    <h3 class="font-semibold text-lg mt-6 mb-3">Menu Admin:</h3>
                    
                    <!-- Tombol 1: Kelola User (Biru) -->
                    <a href="{{ route('admin.users.index') }}" 
                       style="display: inline-block; 
                              background-color: #007bff; 
                              color: white; 
                              padding: 8px 8px; 
                              margin-top: 8px;
                              margin-bottom: 8px; 
                              text-decoration: none; 
                              border-radius: 8px; 
                              box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                              transition: transform 0.2s;">
                        Kelola User Karyawan & Adminㅤ
                    </a>
                    <br>
                    <!-- Tombol 2: Kelola Absensi (Teal/Biru Muda) -->
                    <a href="{{ route('admin.absensi.index') }}" 
                       style="display: inline-block; 
                              background-color: #17a2b8; 
                              color: white; 
                              padding: 8px 8px; 
                              margin-bottom: 8px; 
                              text-decoration: none; 
                              border-radius: 8px; 
                              font-weight: 600; 
                              box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                              transition: transform 0.2s;">
                        Lihat & Kelola Semua Absensi ㅤ
                    </a>
<br>
                    <!-- == TAMBAHKAN TOMBOL BARU INI == -->
                    <!-- Tombol 3: Pengaturan Jam (Abu-abu) -->
                    <a href="{{ route('admin.pengaturan.edit') }}" 
                       style="display: inline-block; 
                              background-color: #76899a; 
                              color: white; 
                              padding: 8px 8px; 
                              margin-bottom: 8px; 
                              text-decoration: none; 
                              border-radius: 8px; 
                              font-weight: 600; 
                              box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                              transition: transform 0.2s;">
                        Atur Jam Masuk & Pulangㅤㅤㅤ
                    </a>
                    
                    <!-- ============================================== -->
                    <!-- == AKHIR DARI BAGIAN YANG DIPERBARUI == -->
                    <!-- ============================================== -->
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>