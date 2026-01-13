@extends('layouts.superadmin')

@section('content')
<div class="container-fluid">
    <h2>Log Aktivitas</h2>
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari User...">
        </div>
        <div class="col-md-4">
            <input type="date" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Tanggal</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Owner 1</td>
                        <td>Login</td>
                        <td>13/01/2026 10:30</td>
                        <td>192.168.1.1</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Kasir 1</td>
                        <td>Transaksi</td>
                        <td>13/01/2026 11:00</td>
                        <td>192.168.1.2</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection