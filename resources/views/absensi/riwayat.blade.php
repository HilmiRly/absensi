<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Absensi Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <p>Berikut adalah catatan dari semua absensi yang pernah Anda lakukan.</p>

                    <div style="overflow-x: auto; margin-top: 20px;">
                        <table style="width: 100%; min-width: 800px; border-collapse: collapse; border: 1px solid #ddd;">
                            <thead style="background-color: #f8f9fa;">
                                <tr>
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
                                </tr>
                            </thead>
                            <tbody style="background-color: #fff;">
                                
                                @forelse ($absensi as $index => $item)
                                <tr style="background-color: {{ $index % 2 == 0 ? '#fff' : '#f8f9fa' }};">
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        {{ Carbon\Carbon::parse($item->tanggal_absensi)->format('d F Y') }}
                                    </td>
                                    
                                    <!-- ==== LIHAT PERUBAHAN DI SINI ==== -->
                                    <td style="padding: 12px 15px; border-bottom: 1px solid #ddd; vertical-align: middle;">
                                        @if ($item->status == 'Hadir')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #d4edda; color: #155724; border-radius: 4px;">Hadir</span>
                                        
                                        <!-- TAMBAHKAN 'ELSEIF' INI -->
                                        @elseif ($item->status == 'Terlambat')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #f8d7da; color: #721c24; border-radius: 4px;">Terlambat</span>
                                        
                                        @elseif ($item->status == 'Sakit')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #fff3cd; color: #856404; border-radius: 4px;">Sakit</span>
                                        @elseif ($item->status == 'Izin')
                                            <span style="padding: 3px 8px; font-size: 12px; font-weight: 600; background-color: #e2e3e5; color: #383d41; border-radius: 4px;">Izin</span>
                                        @endif
                                    </td>
                                    <!-- ==== AKHIR PERUBAHAN ==== -->
                                    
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
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" style="padding: 12px 15px; text-align: center; color: #777;">
                                        Anda belum memiliki riwayat absensi.
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        {{ $absensi->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>