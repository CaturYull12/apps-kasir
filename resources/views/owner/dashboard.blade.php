@extends('layouts.owner')

@section('title', 'Dashboard Owner')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Penjualan</h3>
        <p class="text-3xl font-bold text-green-600">Rp 5.000.000</p>
        <p class="text-sm text-gray-500 mt-2">Bulan ini</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Transaksi</h3>
        <p class="text-3xl font-bold text-blue-600">45</p>
        <p class="text-sm text-gray-500 mt-2">Bulan ini</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Produk Aktif</h3>
        <p class="text-3xl font-bold text-purple-600">28</p>
        <p class="text-sm text-gray-500 mt-2">Total produk</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Kasir Aktif</h3>
        <p class="text-3xl font-bold text-orange-600">3</p>
        <p class="text-sm text-gray-500 mt-2">Kasir online</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Penjualan Hari Ini</h2>
        <p class="text-2xl font-bold text-green-600">Rp 1.250.000</p>
        <p class="text-sm text-gray-500 mt-2">12 transaksi</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Produk Terlaris</h2>
        <ul class="space-y-2 text-sm">
            <li>1. Produk A - 45 unit</li>
            <li>2. Produk B - 32 unit</li>
            <li>3. Produk C - 28 unit</li>
        </ul>
    </div>
</div>
@endsection