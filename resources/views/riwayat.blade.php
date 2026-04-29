<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Peminjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border border-gray-100">
                
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Daftar Aktivitas Peminjaman</h3>
                    <p class="text-sm text-gray-500">Pantau status pengajuan peminjaman alat Anda di sini.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                {{-- Header dipisah: Foto dan Alat jadi kolom sendiri --}}
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Durasi Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($riwayats as $r)
                                <tr class="hover:bg-gray-50 transition">
                                    {{-- Kolom 1: Foto --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="h-14 w-14 flex-shrink-0">
                                            @if($r->alat && $r->alat->foto)
                                                <img class="h-14 w-14 rounded-lg object-cover shadow-sm border border-gray-200" 
                                                     src="{{ asset('storage/' . $r->alat->foto) }}" 
                                                     alt="Foto Alat">
                                            @else
                                                <div class="h-14 w-14 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 border border-dashed text-[10px]">
                                                    No Pic
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Nama Alat --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900 uppercase">
                                            {{ $r->alat->nama_alat ?? 'Alat Tidak Ditemukan' }}
                                        </div>
                                        <div class="text-[11px] text-indigo-600 font-medium italic">
                                            {{ $r->alat->kategori->nama_kategori ?? 'Umum' }}
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Jumlah --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-700 font-medium">{{ $r->jumlah }} Unit</span>
                                    </td>

                                    {{-- Kolom 4: Durasi --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 font-medium">
                                            {{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-400 italic">
                                            sampai {{ \Carbon\Carbon::parse($r->tanggal_kembali)->translatedFormat('d M Y') }}
                                        </div>
                                    </td>

                                    {{-- Kolom 5: Status --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClasses = [
                                                'menunggu' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'disetujui' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'kembali' => 'bg-green-100 text-green-800 border-green-200',
                                                'ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                            ];
                                            $currentStatus = strtolower($r->status);
                                            $class = $statusClasses[$currentStatus] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-[10px] leading-5 font-extrabold rounded-full border {{ $class }} uppercase">
                                            {{ $r->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- Colspan diubah jadi 5 karena kolom bertambah --}}
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                            </svg>
                                            <span class="text-gray-500 font-medium">Belum ada riwayat peminjaman.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>