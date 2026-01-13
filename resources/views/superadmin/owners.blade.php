@extends('layouts.superadmin')

@section('title', 'Kelola Owner')
@section('page-title', 'Kelola Owner')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">Daftar Owner</h2>
    <button class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Tambah Owner</button>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama Toko</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Owner 1</td>
                <td class="px-6 py-3">owner1@example.com</td>
                <td class="px-6 py-3">Toko ABC</td>
                <td class="px-6 py-3"><span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Aktif</span></td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Owner 2</td>
                <td class="px-6 py-3">owner2@example.com</td>
                <td class="px-6 py-3">Toko XYZ</td>
                <td class="px-6 py-3"><span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Aktif</span></td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection