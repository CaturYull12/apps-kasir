@extends('layouts.cashier')

@section('title', 'Produk')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-lg transition">
        <div class="h-32 bg-gray-200 rounded mb-2"></div>
        <h3 class="font-semibold">Produk 1</h3>
        <p class="text-gray-600 text-sm">SKU: 001</p>
        <p class="text-lg font-bold text-blue-600 mt-2">Rp 50.000</p>
        <button class="w-full mt-2 bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Tambah ke Keranjang</button>
    </div>

    <div class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-lg transition">
        <div class="h-32 bg-gray-200 rounded mb-2"></div>
        <h3 class="font-semibold">Produk 2</h3>
        <p class="text-gray-600 text-sm">SKU: 002</p>
        <p class="text-lg font-bold text-blue-600 mt-2">Rp 75.000</p>
        <button class="w-full mt-2 bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Tambah ke Keranjang</button>
    </div>

    <div class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-lg transition">
        <div class="h-32 bg-gray-200 rounded mb-2"></div>
        <h3 class="font-semibold">Produk 3</h3>
        <p class="text-gray-600 text-sm">SKU: 003</p>
        <p class="text-lg font-bold text-blue-600 mt-2">Rp 100.000</p>
        <button class="w-full mt-2 bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Tambah ke Keranjang</button>
    </div>

    <div class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-lg transition">
        <div class="h-32 bg-gray-200 rounded mb-2"></div>
        <h3 class="font-semibold">Produk 4</h3>
        <p class="text-gray-600 text-sm">SKU: 004</p>
        <p class="text-lg font-bold text-blue-600 mt-2">Rp 125.000</p>
        <button class="w-full mt-2 bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Tambah ke Keranjang</button>
    </div>
</div>
@endsection