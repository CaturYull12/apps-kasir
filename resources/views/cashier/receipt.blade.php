@extends('layouts.cashier')

@section('title', 'Struk Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">STRUK PEMBAYARAN</h1>
        <p class="text-gray-600">POS System</p>
    </div>

    <div class="border-b pb-4 mb-4">
        <p><strong>No. Transaksi:</strong> #TRX001</p>
        <p><strong>Tanggal:</strong> 13/01/2026 10:30</p>
        <p><strong>Kasir:</strong> Nama Kasir</p>
    </div>

    <table class="w-full mb-4 border-b pb-4">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Produk</th>
                <th class="py-2">Qty</th>
                <th class="py-2">Harga</th>
                <th class="py-2 text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="py-2">Produk 1</td>
                <td class="py-2">2</td>
                <td class="py-2">Rp 50.000</td>
                <td class="py-2 text-right">Rp 100.000</td>
            </tr>
            <tr>
                <td class="py-2">Produk 2</td>
                <td class="py-2">1</td>
                <td class="py-2">Rp 75.000</td>
                <td class="py-2 text-right">Rp 75.000</td>
            </tr>
        </tbody>
    </table>

    <div class="text-right mb-6">
        <div class="flex justify-end gap-4 mb-2">
            <span>Subtotal:</span>
            <span>Rp 175.000</span>
        </div>
        <div class="flex justify-end gap-4 mb-2">
            <span>Diskon:</span>
            <span>Rp 0</span>
        </div>
        <div class="flex justify-end gap-4 border-t pt-2 font-bold text-lg">
            <span>Total:</span>
            <span>Rp 175.000</span>
        </div>
    </div>

    <div class="border-b pb-4 mb-4">
        <p><strong>Metode Pembayaran:</strong> Tunai</p>
        <p><strong>Jumlah Bayar:</strong> Rp 200.000</p>
        <p><strong>Kembalian:</strong> Rp 25.000</p>
    </div>

    <div class="text-center text-sm text-gray-600 mb-6">
        <p>Terima kasih telah berbelanja!</p>
        <p>Semoga anda puas dengan layanan kami</p>
    </div>

    <div class="flex gap-4">
        <button onclick="window.print()" class="flex-1 bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Cetak</button>
        <a href="{{ route('cashier.dashboard') }}" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600 text-center">Kembali</a>
    </div>
</div>
@endsection