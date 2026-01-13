@extends('layouts.owner')

@section('content')
<div class="container-fluid">
    <h2>Laporan Penjualan</h2>
    <div class="row mb-3">
        <div class="col-md-3">
            <input type="date" class="form-control" placeholder="Dari Tanggal">
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" placeholder="Sampai Tanggal">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Export</button>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No Transaksi</th>
                        <th>Kasir</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#TRX001</td>
                        <td>Kasir 1</td>
                        <td>13/01/2026</td>
                        <td>Rp 500.000</td>
                        <td>
                            <button class="btn btn-sm btn-info">Lihat Detail</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection