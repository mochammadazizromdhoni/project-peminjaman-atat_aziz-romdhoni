<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Alat</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alat</label> 
                                <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus> 
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                <select name="kategori_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                                    @foreach($kategoris as $k)
                                        <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                                <input type="number" name="stok" value="{{ $alat->stok }}" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700">Foto Alat</label>
                            
                            <div class="mb-2">
                                <p class="text-xs text-gray-500 mb-1">Foto saat ini:</p>
                                @if($alat->foto)
                                    <img src="{{ asset('storage/' . $alat->foto) }}" alt="Foto" class="w-32 h-32 object-cover rounded-lg border shadow-sm bg-gray-50">
                                @else
                                    <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400 border border-dashed">
                                        Tidak ada foto
                                    </div>
                                @endif
                            </div>

                            <div>
                                <input type="file" name="foto" accept="image/*"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <p class="mt-1 text-xs text-gray-400 font-italic text-red-400">*Kosongkan jika tidak ingin mengganti foto</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t flex items-center gap-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-8 rounded-md text-sm transition shadow-md">
                            Update Alat
                        </button>
                        <a href="{{ route('admin.alat') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                            Batal 
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>