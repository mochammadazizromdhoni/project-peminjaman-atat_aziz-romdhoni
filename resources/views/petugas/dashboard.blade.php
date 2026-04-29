<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-6 bg-green-500 text-white px-4 py-3 rounded-lg shadow-md flex justify-between items-center">
                    <span><strong class="font-bold">Berhasil!</strong> {{ session('success') }}</span>
                    <button type="button" class="text-white font-bold" onclick="this.parentElement.style.display='none'">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-t-4 border-indigo-600">
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">📊 Kelola Peminjaman</h3>
                        <p class="text-sm text-gray-500 mt-1">Verifikasi permintaan dan konfirmasi pengembalian alat di sini.</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Alat & Foto</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Informasi Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($semua_data as $data)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    {{-- Kolom Peminjam --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $data->user->name }}</div>
                                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $data->user->email }}</div>
                                    </td>

                                    {{-- Kolom Alat dengan Foto --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-14 w-14 flex-shrink-0">
                                                @if($data->alat->foto)
                                                    <img class="h-14 w-14 rounded-lg object-cover border border-gray-200 shadow-sm" 
                                                         src="{{ asset('storage/' . $data->alat->foto) }}" 
                                                         alt="{{ $data->alat->nama_alat }}">
                                                @else
                                                    <div class="h-14 w-14 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 border border-dashed">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-800 uppercase">{{ $data->alat->nama_alat }}</div>
                                                <div class="text-xs text-indigo-600 font-semibold">{{ $data->jumlah }} Unit</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Tanggal --}}
                                   <td class="px-6 py-4 text-sm text-gray-500">
                                        <div class="flex flex-col space-y-1">
                                            @if($data->status == 'kembali')
                                                <span class="text-[11px] text-green-700 font-bold bg-green-50 px-3 py-1 rounded-md border border-green-200 w-fit">
                                                    ✅ DIKEMBALIKAN: {{ \Carbon\Carbon::parse($data->tgl_dikembalikan)->translatedFormat('d M Y') }}
                                                </span>
                                            @else
                                                <span class="font-medium text-gray-700 flex items-center gap-1">
                                                    📅 {{ \Carbon\Carbon::parse($data->tanggal_pinjam)->translatedFormat('d M Y') }} - 
                                                    {{ \Carbon\Carbon::parse($data->tanggal_kembali)->translatedFormat('d M Y') }}
                                                </span>
                                                
                                                @if($data->status == 'ditolak')
                                                    <span class="text-[10px] text-red-500 italic font-bold">Permintaan Dibatalkan/Ditolak</span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Kolom Status --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $badges = [
                                                'disetujui' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                'menunggu'  => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                                'kembali'   => 'bg-green-100 text-green-700 border-green-200',
                                                'ditolak'   => 'bg-red-100 text-red-700 border-red-200'
                                            ];
                                            $class = $badges[strtolower($data->status)] ?? 'bg-gray-100 text-gray-700';
                                        @endphp
                                        <span class="px-3 py-1 text-[10px] rounded-full border font-extrabold uppercase {{ $class }}">
                                            {{ $data->status == 'disetujui' ? 'SEDANG DIPINJAM' : $data->status }}
                                        </span>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium">
                                        @if($data->status == 'disetujui')
                                            <form action="{{ route('petugas.return', $data->id) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-md transform active:scale-95 transition">KONFIRMASI KEMBALI</button>
                                            </form>

                                        @elseif($data->status == 'menunggu')
                                            <div class="flex justify-end gap-2">
                                                <form action="{{ route('petugas.approve', $data->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button class="bg-green-600 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-green-700 shadow-sm transition">TERIMA</button>
                                                </form>
                                                <form action="{{ route('petugas.reject', $data->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button class="bg-red-600 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-red-700 shadow-sm transition">TOLAK</button>
                                                </form>
                                            </div>

                                        @else
                                            <span class="text-gray-400 text-xs italic">Aktivitas Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>