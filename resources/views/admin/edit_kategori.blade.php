<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kategori</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label> 
                        <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" 
                            [cite_start]class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus> 
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition">
                            Update Kategori 
                        </button>
                        <a href="{{ route('admin.kategori') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                            Batal 
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>