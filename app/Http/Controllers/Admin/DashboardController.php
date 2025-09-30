<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Game;
use App\Models\Topup;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalGames' => Game::count(),
            'totalTopups' => Topup::count(),
            'totalTransactions' => Transaction::count(),
        ]);
    }
}
