@extends('layouts.kasir')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Produk</h5>
                </div>
                <div class="card-body">
                    <div class="row" id="products-list">
                        <!-- Products will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Keranjang Belanja</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm" id="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Cart items will be loaded here -->
                        </tbody>
                    </table>
                    <hr>
                    <div class="text-end">
                        <h5>Total: <span id="grand-total">Rp 0</span></h5>
                        <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#paymentModal">Bayar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('kasir.payment-modal')
@endsection