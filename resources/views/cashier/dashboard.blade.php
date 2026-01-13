@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Transaksi Hari Ini</h3>
        <p class="text-3xl font-bold text-blue-600">12</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Total Penjualan</h3>
        <p class="text-3xl font-bold text-green-600">Rp 2.500.000</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-600 font-semibold mb-2">Rata-rata Transaksi</h3>
        <p class="text-3xl font-bold text-purple-600">Rp 208.333</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Transaksi Terbaru</h2>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">No. Transaksi</th>
                    <th class="px-4 py-2 text-left">Waktu</th>
                    <th class="px-4 py-2 text-left">Total</th>
                    <th class="px-4 py-2 text-left">Metode</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="px-4 py-2">#TRX001</td>
                    <td class="px-4 py-2">13/01/2026 10:30</td>
                    <td class="px-4 py-2">Rp 250.000</td>
                    <td class="px-4 py-2">Tunai</td>
                    <td class="px-4 py-2"><a href="#" class="text-blue-500 hover:underline">Lihat</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection