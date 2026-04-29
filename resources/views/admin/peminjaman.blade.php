<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Data Peminjaman') }} 
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">  
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-indigo-600">
                
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">📋 Daftar Peminjaman Alat</h3>
                        <p class="text-xs text-gray-500">Pantau dan kelola semua riwayat transaksi peminjaman.</p>
                    </div>

                    {{-- DROPDOWN CETAK DENGAN FITUR SEARCH --}}
                    <div class="relative" x-data="{ openMain: false }">
                        <button @click="openMain = !openMain" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md flex items-center transition">
                            <span>🖨️ Opsi Cetak</span>
                            <svg class="ml-2 w-4 h-4 transition-transform" :class="{'rotate-180': openMain}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="openMain" @click.away="openMain = false" class="absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50 overflow-hidden" x-cloak>
                            <div class="py-1">
                                <a href="{{ route('admin.peminjaman.cetak_semua') }}" target="_blank" class="block px-4 py-3 text-sm text-indigo-700 hover:bg-indigo-50 font-bold border-b">
                                    🚀 Cetak Semua Laporan
                                </a>

                                <div x-data="{ openSatuan: true }"> {{-- Buka otomatis saat dropdown utama klik --}}
                                    <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
                                        <div class="flex items-center text-[11px] font-bold text-gray-500 uppercase mb-2">
                                            <span class="mr-2">📄</span> Cetak Satuan (Pilih Data)
                                        </div>
                                        {{-- INPUT SEARCH BARU --}}
                                        <input type="text" id="searchInput" onkeyup="filterPeminjaman()" 
                                            placeholder="Cari nama peminjam..." 
                                            class="w-full px-3 py-2 text-xs border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                                    </div>

                                    <div id="peminjamanList" class="bg-white max-h-64 overflow-y-auto">
                                        @forelse($peminjamans as $p)
                                            <a href="{{ route('admin.peminjaman.cetak_satu', $p->id) }}" target="_blank" 
                                               class="peminjaman-item block px-4 py-3 hover:bg-indigo-50 border-b border-gray-100 flex justify-between items-center transition">
                                                <div class="flex-1 pr-2">
                                                    <div class="text-[12px] font-bold text-gray-800 leading-tight name-target">{{ $p->user->name }}</div>
                                                    <div class="text-[10px] text-gray-400 italic">Alat: {{ $p->alat->nama_alat }}</div>
                                                </div>
                                                
                                                <span class="px-2 py-0.5 text-[9px] font-black rounded uppercase border flex-shrink-0
                                                    {{ $p->status == 'menunggu' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : '' }}
                                                    {{ $p->status == 'disetujui' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' }}
                                                    {{ $p->status == 'kembali' ? 'bg-green-100 text-green-700 border-green-200' : '' }}
                                                    {{ $p->status == 'ditolak' ? 'bg-red-100 text-red-700 border-red-200' : '' }}">
                                                    {{ $p->status == 'disetujui' ? 'DIPINJAM' : ($p->status == 'kembali' ? 'SELESAI' : $p->status) }}
                                                </span>
                                            </a>
                                        @empty
                                            <div class="px-6 py-4 text-xs text-gray-400 italic text-center">Belum ada data.</div>
                                        @endforelse
                                        {{-- Pesan jika pencarian tidak ditemukan --}}
                                        <div id="noResult" class="hidden px-6 py-8 text-center text-gray-400 text-xs italic">
                                            Nama peminjam tidak ditemukan...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABEL UTAMA --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Foto Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Alat & Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Durasi Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($peminjamans as $p)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $p->user->name }}</div>
                                    <div class="text-[10px] text-gray-400 tracking-tight">{{ $p->user->email }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="h-12 w-12">
                                        @if($p->alat->foto)
                                            <img class="h-12 w-12 rounded-lg object-cover border border-gray-200 shadow-sm" 
                                                 src="{{ asset('storage/' . $p->alat->foto) }}" 
                                                 alt="{{ $p->alat->nama_alat }}">
                                        @else
                                            <div class="h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 border border-dashed text-[10px] text-center px-1">
                                                No Image
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-800 uppercase">{{ $p->alat->nama_alat }}</div>
                                    <div class="text-xs text-indigo-600 font-semibold">{{ $p->jumlah }} Unit</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex flex-col text-[11px]">
                                        <span class="font-medium text-gray-700">📅 {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}</span>
                                        <span class="text-gray-400 my-0.5">sampai</span>
                                        <span class="font-medium text-red-500">⌛ {{ \Carbon\Carbon::parse($p->tanggal_kembali)->translatedFormat('d M Y') }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $badges = [
                                            'menunggu' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            'disetujui' => 'bg-blue-100 text-blue-700 border-blue-200',
                                            'kembali' => 'bg-green-100 text-green-700 border-green-200',
                                            'ditolak' => 'bg-red-100 text-red-700 border-red-200',
                                        ];
                                        $labels = [
                                            'menunggu' => 'MENUNGGU',
                                            'disetujui' => 'DIPINJAM',
                                            'kembali' => 'SELESAI',
                                            'ditolak' => 'DITOLAK',
                                        ];
                                        $class = $badges[strtolower($p->status)] ?? 'bg-gray-100 text-gray-700';
                                        $label = $labels[strtolower($p->status)] ?? strtoupper($p->status);
                                    @endphp
                                    <span class="px-3 py-1 text-[10px] rounded-full border font-black {{ $class }}">
                                        {{ $label }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route('admin.peminjaman.destroy', $p->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus data peminjaman ini secara permanen?')" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg transition-all duration-200 font-bold text-xs uppercase shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT PENCARIAN UNTUK DROPDOWN CETAK --}}
    <script>
        function filterPeminjaman() {
            var input = document.getElementById('searchInput');
            var filter = input.value.toLowerCase();
            var list = document.getElementById('peminjamanList');
            var items = list.getElementsByClassName('peminjaman-item');
            var noResult = document.getElementById('noResult');
            var found = false;

            for (var i = 0; i < items.length; i++) {
                var nameField = items[i].getElementsByClassName('name-target')[0];
                var txtValue = nameField.textContent || nameField.innerText;

                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    items[i].style.display = "flex"; // Gunakan flex agar layout badge tetap rapi
                    found = true;
                } else {
                    items[i].style.display = "none";
                }
            }

            // Tampilkan pesan "Tidak ditemukan" jika pencarian zonk
            if (found) {
                noResult.classList.add('hidden');
            } else {
                noResult.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>