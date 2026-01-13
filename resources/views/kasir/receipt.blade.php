@extends('layouts.kasir')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Struk Transaksi</h5>
                </div>
                <div class="card-body">
                    <p><strong>No. Transaksi:</strong> #{{ $transaction->transaction_number }}</p>
                    <p><strong>Tanggal:</strong> {{ $transaction->transaction_date->format('d/m/Y H:i') }}</p>
                    <hr>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->transactionDetails as $detail)
                            <tr>
                                <td>{{ $detail->product->name }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <hr>
                    <h5 class="text-end">Total: <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></h5>
                    <p class="text-end"><strong>Metode Pembayaran:</strong> {{ $transaction->payment_method }}</p>
                    <div class="mt-4">
                        <button class="btn btn-primary" onclick="window.print()">Cetak</button>
                        <a href="{{ route('kasir.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection