<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function dashboard()
    {
        return view('cashier.dashboard');
    }

    public function products()
    {
        $products = Product::where('store_id', auth()->user()->store_id)->get();
        return view('cashier.products', compact('products'));
    }

    public function receipt($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('cashier.receipt', compact('transaction'));
    }

    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'payment_method' => 'required|in:cash,card,transfer',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        $total = 0;
        foreach ($validated['items'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $transaction = Transaction::create([
            'store_id' => auth()->user()->store_id,
            'cashier_id' => auth()->id(),
            'transaction_number' => 'TRX' . time(),
            'total_amount' => $total,
            'paid_amount' => $validated['paid_amount'],
            'change_amount' => $validated['paid_amount'] - $total,
            'payment_method' => $validated['payment_method'],
            'status' => 'completed',
        ]);

        return redirect()->route('cashier.receipt', $transaction->id);
    }
}
