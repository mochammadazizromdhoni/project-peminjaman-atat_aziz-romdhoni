<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Alat') }} 
        </h2>
    </x-slot>

    <div class="py-12"> 
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> 
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"> 
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Tambah Alat</h3> 
                
                <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4"> 
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alat</label>
                            <input type="text" name="nama_alat" placeholder="Contoh: Samsung S21" required 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Alat</label>
                            <input type="file" name="foto" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-2/3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select name="kategori_id" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-1/3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                            <input type="number" name="stok" placeholder="0" required 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-md text-sm transition shadow-md"> 
                        Simpan Alat Baru
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"> 
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Alat - Alat</h3> 
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200"> 
                        <thead class="bg-gray-50"> 
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Alat</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stok</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th> 
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200"> 
                            @foreach($alats as $a) 
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2">
                                    @if($a->foto)
                                        <img src="{{ asset('storage/' . $a->foto) }}" alt="Foto" class="w-12 h-12 object-cover rounded-lg border shadow-sm">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center text-[10px] text-gray-400">No Img</div>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-sm font-semibold text-gray-800">{{ $a->nama_alat }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs">{{ $a->kategori->nama_kategori }}</span>
                                </td> 
                                <td class="px-4 py-2 text-sm text-center text-gray-800 font-medium">{{ $a->stok }}</td> 
                                <td class="px-4 py-2 text-right space-x-3"> 
                                    <a href="{{ route('admin.alat.edit', $a->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-bold">Edit</a>
                                    
                                    <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST" class="inline"> 
                                        @csrf @method('DELETE') 
                                        <button type="submit" onclick="return confirm('Hapus alat ini?')" class="text-red-500 hover:text-red-700 text-sm font-medium">Hapus</button> 
                                    </form>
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