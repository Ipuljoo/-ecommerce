@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-sm rounded-lg p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Tambah Produk Baru</h2>

    <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Kategori Produk -->
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                Kategori Produk
            </label>
            <select name="category_id" id="category_id" required
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name ?? $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama Produk -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                Nama Produk
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                placeholder="Masukkan nama produk"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Harga & Stok (2 Kolom Sejajar) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                    Harga
                </label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required
                    placeholder="Contoh: 150000"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                    Stok
                </label>
                <input type="number" name="stock" id="stock" value="{{ old('stock') }}" required
                    placeholder="Contoh: 10"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @error('stock')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Deskripsi -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                Deskripsi
            </label>
            <textarea name="description" id="description" rows="4"
                placeholder="Tuliskan deskripsi produk..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center space-x-3 pt-2">
            <button type="submit"
                class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                Simpan Produk
            </button>
            <a href="{{ route('products.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection