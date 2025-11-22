<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah User Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf <div>
                            <label for="name">Nama</label>
                            <input id="name" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" type="text" name="name" required autofocus />
                        </div>

                        <div class="mt-4">
                            <label for="email">Email</label>
                            <input id="email" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" type="email" name="email" required />
                        </div>
                        
                        <div class="mt-4">
                            <label for="role">Role</label>
                            <select name="role" id="role" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                <option value="karyawan">Karyawan</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="mt-4">
                            <label for="password">Password</label>
                            <input id="password" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" type="password" name="password" required />
                        </div>

                        <div class="mt-4">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input id="password_confirmation" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" type="password" name="password_confirmation" required />
                        </div>

                        <div style="text-align: right; margin-top: 20px;">
                            <a href="{{ route('admin.users.index') }}" 
                               style="background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px; font-size: 14px;">
                                Batal
                            </a>
                        
                            <button type="submit" 
                                    style="background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                                Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>