<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'required|numeric|min:0',
            'daily_target_percent' => 'nullable|numeric|min:0',
            'max_daily_loss_percent' => 'nullable|numeric|min:0',
        ]);

        Auth::user()->accounts()->create($validated);

        return redirect()->route('trades.index')->with('success', 'Trading Account created successfully!');
    }
}
