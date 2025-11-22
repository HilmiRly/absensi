<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Notifikasi Sukses -->
                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; border-color: #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <!-- Notifikasi Error -->
                    @if (session('error'))
                        <div style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <!-- Tombol Tambah User Baru -->
                    <a href="{{ route('admin.users.create') }}" 
                       style="background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; display: inline-block; font-size: 14px; font-weight: 600;">
                        Tambah User Baru
                    </a>

                    <!-- ============================================== -->
                    <!-- == TABEL YANG DIPERBAGUS DENGAN CSS INLINE == -->
                    <!-- ============================================== -->
                    <div style="overflow-x: auto;"> <!-- Agar bisa di-scroll di HP -->
                        <table style="width: 100%; min-width: 600px; border-collapse: collapse; border: 1px solid #ddd;">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Nama
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Email
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Role
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #fff;">
                                
                                @forelse ($users as $index => $user)
                                <tr style="background-color: {{ $index % 2 == 0 ? '#fff' : '#f8f9fa' }};"> <!-- Zebra striping -->
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ $user->name }}
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ $user->email }}
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        @if ($user->role == 'admin')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #f8d7da; color: #721c24; border-radius: 4px;">
                                                Admin
                                            </span>
                                        @else
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #d1ecf1; color: #0c5460; border-radius: 4px;">
                                                Karyawan
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        <!-- Tombol Aksi Edit -->
                                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                                           style="color: #007bff; text-decoration: none; font-weight: 600; font-size: 14px; margin-right: 10px;">
                                           Edit
                                        </a>
                                        
                                        <!-- Form Aksi Hapus -->
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="color: #dc3545; text-decoration: none; font-weight: 600; font-size: 14px; background: none; border: none; padding: 0; cursor: pointer;"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" style="padding: 12px 15px; text-align: center; color: #777;">
                                        Tidak ada data user.
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Link Paginasi (Breeze default styling) -->
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>