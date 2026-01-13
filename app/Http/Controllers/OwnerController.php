<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $store_id = auth()->user()->store_id;
        $transactions = Transaction::where('store_id', $store_id)->count();
        $products = Product::where('store_id', $store_id)->count();
        $cashiers = User::where('store_id', $store_id)->where('role', 'cashier')->count();

        return view('owner.dashboard', compact('transactions', 'products', 'cashiers'));
    }

    public function cashiers()
    {
        $store_id = auth()->user()->store_id;
        $cashiers = User::where('store_id', $store_id)->where('role', 'cashier')->get();
        return view('owner.cashiers', compact('cashiers'));
    }

    public function products()
    {
        $store_id = auth()->user()->store_id;
        $products = Product::where('store_id', $store_id)->get();
        return view('owner.products', compact('products'));
    }

    public function reports()
    {
        $store_id = auth()->user()->store_id;
        $transactions = Transaction::where('store_id', $store_id)->get();
        return view('owner.reports', compact('transactions'));
    }
}
