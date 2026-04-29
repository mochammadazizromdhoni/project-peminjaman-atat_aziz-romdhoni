<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Peminjaman Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="bg-green-500 text-white px-4 py-3 rounded-lg shadow-md mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-500 text-white px-4 py-3 rounded-lg shadow-md mb-6">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Header & Search --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800">Daftar Alat Tersedia</h3>
                        <p class="text-sm text-gray-500">Pilih alat yang ingin Anda gunakan dan ajukan peminjaman.</p>
                    </div>
                    
                    <form action="{{ route('dashboard') }}" method="GET" class="flex w-full md:w-auto gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari alat..." 
                               class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm w-full md:w-64">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md text-sm transition">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            {{-- Grid Daftar Alat --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($alats as $alat)
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col">
                        
                        {{-- Bagian Foto --}}
                        <div class="relative h-56 bg-gray-100 overflow-hidden">
                            @if($alat->foto)
                                <img src="{{ asset('storage/' . $alat->foto) }}" 
                                     alt="{{ $alat->nama_alat }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-xs font-medium italic">Foto tidak tersedia</span>
                                </div>
                            @endif
                            
                            {{-- Badge Stok --}}
                            <div class="absolute top-4 right-4">
                                <span class="{{ $alat->stok > 0 ? 'bg-green-500' : 'bg-red-500' }} text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                    Stok: {{ $alat->stok }}
                                </span>
                            </div>
                        </div>

                        {{-- Konten Card --}}
                        <div class="p-6 flex-grow flex flex-col">
                            <h4 class="text-xl font-bold text-gray-800 mb-1 truncate">{{ $alat->nama_alat }}</h4>
                            <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider mb-4">
                                {{ $alat->kategori->nama_kategori ?? 'Umum' }}
                            </p>
                            
                            <form action="{{ route('pinjam.store') }}" method="POST" class="space-y-4 mt-auto">
                                @csrf
                                <input type="hidden" name="alat_id" value="{{ $alat->id }}">
                                
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Jumlah Unit</label>
                                    <input type="number" name="jumlah" min="1" max="{{ $alat->stok }}" value="1" required 
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-[10px]">Mulai Pinjam</label>
                                        <input type="date" name="tanggal_pinjam" required min="{{ date('Y-m-d') }}"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-[10px]">Selesai</label>
                                        <input type="date" name="tanggal_kembali" required min="{{ date('Y-m-d') }}"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs">
                                    </div>
                                </div>

                                <button type="submit" 
                                        class="w-full py-3 rounded-xl font-bold text-white transition-all transform active:scale-95 {{ $alat->stok > 0 ? 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200 shadow-lg' : 'bg-gray-300 cursor-not-allowed shadow-none' }}"
                                        {{ $alat->stok > 0 ? '' : 'disabled' }}>
                                    {{ $alat->stok > 0 ? 'Ajukan Peminjaman' : 'Maaf, Stok Habis' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-2xl text-center border-2 border-dashed border-gray-200">
                        <p class="text-gray-500 font-medium">Alat yang Anda cari tidak tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>