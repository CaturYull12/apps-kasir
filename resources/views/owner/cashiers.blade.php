@extends('layouts.owner')

@section('title', 'Kelola Kasir')
@section('page-title', 'Kelola Kasir')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">Daftar Kasir</h2>
    <button class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Tambah Kasir</button>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Bergabung</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Kasir 1</td>
                <td class="px-6 py-3">kasir1@example.com</td>
                <td class="px-6 py-3"><span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Aktif</span></td>
                <td class="px-6 py-3">10/01/2026</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">Kasir 2</td>
                <td class="px-6 py-3">kasir2@example.com</td>
                <td class="px-6 py-3"><span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Aktif</span></td>
                <td class="px-6 py-3">08/01/2026</td>
                <td class="px-6 py-3 text-sm">
                    <button class="text-blue-500 hover:underline mr-3">Edit</button>
                    <button class="text-red-500 hover:underline">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection