@extends('layouts.superadmin')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
<div class="mb-6 bg-white rounded-lg shadow p-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-2">Cari User</label>
            <input type="text" placeholder="Cari nama/email..." class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-2">Tanggal</label>
            <input type="date" class="w-full border rounded px-3 py-2">
        </div>
        <div class="flex items-end">
            <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Filter</button>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">User</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aktivitas</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Deskripsi</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal/Jam</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">IP Address</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Owner 1</td>
                <td class="px-6 py-3"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Login</span></td>
                <td class="px-6 py-3">Login sukses</td>
                <td class="px-6 py-3 text-sm">13/01/2026 10:30</td>
                <td class="px-6 py-3">192.168.1.1</td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Kasir 1</td>
                <td class="px-6 py-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Transaksi</span></td>
                <td class="px-6 py-3">Membuat transaksi #TRX001</td>
                <td class="px-6 py-3 text-sm">13/01/2026 11:00</td>
                <td class="px-6 py-3">192.168.1.2</td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Owner 1</td>
                <td class="px-6 py-3"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Edit</span></td>
                <td class="px-6 py-3">Mengubah produk</td>
                <td class="px-6 py-3 text-sm">13/01/2026 11:15</td>
                <td class="px-6 py-3">192.168.1.1</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection