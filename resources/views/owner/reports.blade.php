@extends('layouts.owner')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="mb-6 bg-white rounded-lg shadow p-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-2">Dari Tanggal</label>
            <input type="date" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-2">Sampai Tanggal</label>
            <input type="date" class="w-full border rounded px-3 py-2">
        </div>
        <div class="flex items-end">
            <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Filter</button>
        </div>
        <div class="flex items-end">
            <button class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">Export PDF</button>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">No. Transaksi</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Kasir</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Total</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Metode</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">#TRX001</td>
                <td class="px-6 py-3">Kasir 1</td>
                <td class="px-6 py-3">13/01/2026</td>
                <td class="px-6 py-3 font-semibold">Rp 250.000</td>
                <td class="px-6 py-3">Tunai</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline">Lihat Detail</button>
                </td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">#TRX002</td>
                <td class="px-6 py-3">Kasir 2</td>
                <td class="px-6 py-3">13/01/2026</td>
                <td class="px-6 py-3 font-semibold">Rp 500.000</td>
                <td class="px-6 py-3">Kartu</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline">Lihat Detail</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection