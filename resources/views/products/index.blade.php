@extends('layouts.app')

@section('content')
<div class="bg-white shadow-sm rounded-lg p-6">
    <!-- Header & Tombol Tambah -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Daftar Produk</h2>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
            + Tambah Produk
        </a>
    </div>

    <!-- Tabel Produk -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200 text-gray-700 text-sm uppercase">
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">Nama Produk</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                @foreach ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="py-3 px-4">{{ $product->category->name ?? '-' }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">{{ $product->stock ?? 0 }}</td>
                    <td class="py-3 px-4 text-center space-x-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600">
                            Edit
                        </a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection