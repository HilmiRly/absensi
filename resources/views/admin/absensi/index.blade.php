<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lihat & Kelola Semua Absensi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <p>Berikut adalah catatan absensi dari semua karyawan.</p>
                    
                    <!-- Notifikasi Sukses (Untuk Edit/Hapus) -->
                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; border-color: #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div style="overflow-x: auto; margin-top: 20px;">
                        <table style="width: 100%; min-width: 900px; border-collapse: collapse; border: 1px solid #ddd;">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Nama Karyawan
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Tanggal
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Status
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Jam Masuk
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Jam Pulang
                                    </th>
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Bukti
                                    </th>
                                    <!-- == TAMBAHKAN KOLOM HEADER INI == -->
                                    <th style="padding: 12px 15px; text-align: left; border-bottom: 2px solid #ddd; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #555;">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #fff;">
                                
                                @forelse ($semua_absensi as $index => $item)
                                <tr style="background-color: {{ $index % 2 == 0 ? '#fff' : '#f8f9fa' }};">
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ $item->user->name ?? 'User Dihapus' }}
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ Carbon\Carbon::parse($item->tanggal_absensi)->format('d F Y') }}
                                    </td>
                                    
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        <!-- (Label Status Berwarna) -->
                                        @if ($item->status == 'Hadir')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #d4edda; color: #155724; border-radius: 4px;">Hadir</span>
                                        @elseif ($item->status == 'Terlambat')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #f8d7da; color: #721c24; border-radius: 4px;">Terlambat</span>
                                        @elseif ($item->status == 'Sakit')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #fff3cd; color: #856404; border-radius: 4px;">Sakit</span>
                                        @elseif ($item->status == 'Izin')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #e2e3e5; color: #383d41; border-radius: 4px;">Izin</span>
                                        @endif
                                    </td>
                                    
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ $item->jam_masuk ?? '-' }}
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ $item->jam_pulang ?? '-' }}
                                    </td>
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        @if ($item->bukti)
                                            <a href="{{ asset($item->bukti) }}" target="_blank" 
                                               style="color: #007bff; text-decoration: none; font-weight: 600; font-size: 14px;">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    
                                    <!-- == TAMBAHKAN KOLOM AKSI INI == -->
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        <!-- Tombol Aksi Edit -->
                                        <a href="{{ route('admin.absensi.edit', $item->id) }}" 
                                           style="color: #007bff; text-decoration: none; font-weight: 600; font-size: 14px; margin-right: 10px;">
                                           Edit
                                        </a>
                                        
                                        <!-- Form Aksi Hapus -->
                                        <form action="{{ route('admin.absensi.destroy', $item->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="color: #dc3545; text-decoration: none; font-weight: 600; font-size: 14px; background: none; border: none; padding: 0; cursor: pointer;"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data absensi ini?');">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="padding: 12px 15px; text-align: center; color: #777;">
                                        Belum ada data absensi sama sekali.
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        {{ $semua_absensi->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>