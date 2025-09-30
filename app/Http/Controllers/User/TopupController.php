<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Topup;
use App\Models\PurchaseHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopupController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('user.topups.index', compact('games'));
    }

    public function showPackages(Game $game)
    {
        $topups = Topup::where('game_id', $game->id)->get();
        return view('user.topups.packages', compact('game', 'topups'));
    }

    public function purchaseForm(Topup $topup)
    {
        return view('user.topups.purchase', compact('topup'));
    }

    public function purchase(Request $request, Topup $topup)
    {
        $request->validate([
            'game_user_id' => 'required|string',
            'game_server_id' => 'nullable|string',
        ]);

        $purchase = PurchaseHistory::create([
            'user_id' => Auth::id(),
            'topup_id' => $topup->id,
            'game_user_id' => $request->game_user_id,
            'game_server_id' => $request->game_server_id,
            'amount' => $topup->price,
            'status' => 'pending',
        ]);

        return redirect()->route('user.transactions.checkout', $purchase->id);
    }
}