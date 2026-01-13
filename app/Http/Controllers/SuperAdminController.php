<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $owners = User::where('role', 'owner')->count();
        $cashiers = User::where('role', 'cashier')->count();
        $stores = Store::count();
        $products = Product::count();

        return view('superadmin.dashboard', compact('owners', 'cashiers', 'stores', 'products'));
    }

    public function owners()
    {
        $owners = User::where('role', 'owner')->get();
        return view('superadmin.owners', compact('owners'));
    }

    public function cashiers()
    {
        $cashiers = User::where('role', 'cashier')->get();
        return view('superadmin.cashiers', compact('cashiers'));
    }

    public function activities()
    {
        $activities = DB::table('activity_logs')->latest()->get();
        return view('superadmin.activities', compact('activities'));
    }
}
