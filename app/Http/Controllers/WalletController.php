<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{

    public function topup(Request $request)
    {
        $user = Auth::user();
        if ($user->age < 18) {
            return response()->json([
                'error' => 'Permission Denied. Only parents (18+) can top up via card.'
            ], 403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'card_number' => 'required|string', 
        ]);
 
        $user->increment('wallet', $request->amount);

        Payment::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'method' => 'card',
            'type' => 'topup',
            'card_last_four' => substr($request->card_number, -4),
        ]);

        return response()->json([
            'message' => 'Wallet topped up successfully!',
            'new_balance' => $user->wallet
        ]);
    }
    public function getPaymentHistory()
    {
        $history = \App\Models\Payment::where('user_id', Auth::id())
            ->with('course:id,title') 
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($history);
    }
}
