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

                    <!-- Tabel Daftar Riwayat -->
                    <table class="min-w-full divide-y divide-gray-200 border mt-4">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Karyawan
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jam Masuk
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jam Pulang
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Bukti
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            
                            @forelse ($semua_absensi as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <!-- Ini didapat dari relasi 'user' -->
                                    {{ $item->user->name ?? 'User Dihapus' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ Carbon\Carbon::parse($item->tanggal_absensi)->format('d F Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($item->status == 'Hadir')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                                    @elseif ($item->status == 'Sakit')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Sakit</span>
                                    @elseif ($item->status == 'Izin')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Izin</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $item->jam_masuk ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $item->jam_pulang ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if ($item->bukti)
                                        <!-- Gunakan helper 'asset' yang sudah kita perbaiki -->
                                        <a href="{{ asset($item->bukti) }}" target="_blank" class="text-blue-500 hover:underline">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                    Belum ada data absensi sama sekali.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                    
                    <!-- Link Paginasi -->
                    <div class="mt-4">
                        {{ $semua_absensi->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>