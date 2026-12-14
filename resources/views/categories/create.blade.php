@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-sm rounded-lg p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Tambah Kategori Baru</h2>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Nama Kategori -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                Nama Kategori
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                placeholder="Contoh: Elektronik, Pakaian"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center space-x-3 pt-2">
            <button type="submit"
                class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                Simpan Kategori
            </button>
            <a href="{{ route('categories.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection