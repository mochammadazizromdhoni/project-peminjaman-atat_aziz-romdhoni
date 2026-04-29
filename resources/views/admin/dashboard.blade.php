<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 font-medium">
                    {{ __("Selamat Datang di Dashboard Admin. Gunakan menu di atas untuk mengelola data.") }}
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-700">Statistik Sistem (Admin)</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Alat</p>
                        <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $totalAlat }}</h3>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-orange-600 uppercase tracking-wider">Perlu Verifikasi</p>
                        <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $menungguPersetujuan }}</h3>
                        <p class="text-[10px] text-gray-400 mt-2 italic text-orange-500">Permintaan yang belum disetujui.</p>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg text-orange-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Sedang Dipinjam</p>
                        <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $sedangDipinjam }}</h3>
                        <p class="text-[10px] text-gray-400 mt-2 italic">Alat sedang dibawa peminjam.</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Selesai / Kembali</p>
                        <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $selesaiKembali }}</h3>
                        <p class="text-[10px] text-gray-400 mt-2 italic">Total transaksi sukses.</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>