<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PurchaseHistory;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function checkout(PurchaseHistory $purchase)
    {
        if ($purchase->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        return view('user.transactions.checkout', compact('purchase', 'paymentMethods'));
    }

    public function pay(Request $request, PurchaseHistory $purchase)
    {
        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'purchase_history_id' => $purchase->id,
            'payment_method_id' => $request->payment_method_id,
            'transaction_code' => strtoupper(Str::random(10)),
            'amount' => $purchase->amount,
            'status' => 'pending',
        ]);

        return redirect()->route('user.transactions.status', $transaction->id);
    }

    public function status(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.transactions.status', compact('transaction'));
    }

    public function history()
    {
        $transactions = Transaction::with(['purchaseHistory.topup.game', 'paymentMethod'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.transactions.history', compact('transactions'));
    }
}