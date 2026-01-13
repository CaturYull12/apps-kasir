@extends('layouts.superadmin')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Owner</h3>
        <p class="text-3xl font-bold text-blue-600">5</p>
        <p class="text-sm text-gray-500 mt-2">Pemilik Toko</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Kasir</h3>
        <p class="text-3xl font-bold text-green-600">15</p>
        <p class="text-sm text-gray-500 mt-2">Kasir Aktif</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Produk</h3>
        <p class="text-3xl font-bold text-purple-600">120</p>
        <p class="text-sm text-gray-500 mt-2">Di semua toko</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Penjualan</h3>
        <p class="text-3xl font-bold text-orange-600">Rp 50M</p>
        <p class="text-sm text-gray-500 mt-2">Bulan ini</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-4">Ringkasan Sistem</h2>
    <div class="grid grid-cols-2 gap-4">
        <div class="border-b pb-3">
            <p class="text-gray-600">Toko Aktif</p>
            <p class="text-2xl font-bold">5</p>
        </div>
        <div class="border-b pb-3">
            <p class="text-gray-600">Pengguna Aktif</p>
            <p class="text-2xl font-bold">20</p>
        </div>
        <div class="border-b pb-3">
            <p class="text-gray-600">Transaksi Hari Ini</p>
            <p class="text-2xl font-bold">45</p>
        </div>
        <div class="border-b pb-3">
            <p class="text-gray-600">Uptime Sistem</p>
            <p class="text-2xl font-bold">99.9%</p>
        </div>
    </div>
</div>
@endsection