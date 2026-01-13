@extends('layouts.owner')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">Daftar Produk</h2>
    <button class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Tambah Produk</button>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama Produk</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">SKU</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Harga</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Stok</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Kategori</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Produk A</td>
                <td class="px-6 py-3">SKU001</td>
                <td class="px-6 py-3">Rp 50.000</td>
                <td class="px-6 py-3"><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">100</span></td>
                <td class="px-6 py-3">Elektronik</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Produk B</td>
                <td class="px-6 py-3">SKU002</td>
                <td class="px-6 py-3">Rp 75.000</td>
                <td class="px-6 py-3"><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">75</span></td>
                <td class="px-6 py-3">Makanan</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection