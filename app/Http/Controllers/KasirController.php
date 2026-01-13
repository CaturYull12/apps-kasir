<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.index');
    }

    public function processTransaction(Request $request)
    {
        // Process transaction logic
    }

    public function showReceipt($transactionId)
    {
        return view('kasir.receipt');
    }
}
