<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;

class TradeController extends Controller
{
    public function index(Request $request)
    {
        $accounts = Auth::user()->accounts;
        $selectedAccountId = $request->query('account_id', $accounts->first()?->id);
        $account = $accounts->find($selectedAccountId);

        if (!$account) {
            return view('trades.dashboard', [
                'accounts' => $accounts,
                'account' => null,
                'equityCurve' => [],
                'dailyStats' => null,
                'calendarData' => [],
            ]);
        }

        $trades = $account->trades()->orderBy('trade_date')->get();

        // Equity Curve
        $equityCurve = [];
        $currentBalance = $account->balance; // Assuming this is starting balance
        $cumulativePnL = 0;
        
        foreach ($trades as $trade) {
            if ($trade->status === 'CLOSED' && $trade->pnl !== null) {
                $cumulativePnL += $trade->pnl;
                $equityCurve[] = [
                    'date' => $trade->trade_date->format('Y-m-d'),
                    'balance' => $currentBalance + $cumulativePnL,
                ];
            }
        }

        // Daily Stats
        $today = Carbon::today();
        $todayTrades = $account->trades()
            ->whereDate('trade_date', $today)
            ->where('status', 'CLOSED')
            ->get();
            
        $todayPnL = $todayTrades->sum('pnl');
        $dailyTarget = $account->daily_target_percent ? ($account->balance * $account->daily_target_percent / 100) : 0;
        $maxDailyLoss = $account->max_daily_loss_percent ? ($account->balance * $account->max_daily_loss_percent / 100) : 0;

        $dailyStats = [
            'todayPnL' => $todayPnL,
            'dailyTarget' => $dailyTarget,
            'maxDailyLoss' => $maxDailyLoss,
            'targetProgress' => $dailyTarget > 0 ? ($todayPnL / $dailyTarget) * 100 : 0,
            'lossWarning' => $maxDailyLoss > 0 && $todayPnL < -$maxDailyLoss,
        ];

        // Calendar Data
        $calendarData = $account->trades()
            ->where('status', 'CLOSED')
            ->get()
            ->groupBy(function($trade) {
                return $trade->trade_date->format('Y-m-d');
            })
            ->map(function($trades) {
                return $trades->sum('pnl');
            });

        return view('trades.dashboard', compact('accounts', 'account', 'equityCurve', 'dailyStats', 'calendarData'));
    }

    public function create()
    {
        $accounts = Auth::user()->accounts;
        $savedSymbols = Auth::user()->symbols;
        return view('trades.create', compact('accounts', 'savedSymbols'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'symbol' => 'required|string',
            'direction' => 'required|in:BUY,SELL',
            'entry_price' => 'required|numeric',
            'stop_loss' => 'required|numeric',
            'take_profit' => 'required|numeric',
            'risk_percent' => 'required|numeric',
            'reward_percent' => 'required|numeric',
            'setup_image' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'mistakes' => 'nullable|string',
            'trade_date' => 'required|date',
        ]);

        $path = null;
        if ($request->hasFile('setup_image')) {
            $path = $request->file('setup_image')->store('trades', 'public');
        }

        $account = Account::find($validated['account_id']);
        if ($account->user_id !== Auth::id()) {
            abort(403);
        }

        // Save symbol if new
        $symbolExists = Auth::user()->symbols()->where('symbol', strtoupper($validated['symbol']))->exists();
        if (!$symbolExists) {
            Auth::user()->symbols()->create([
                'symbol' => strtoupper($validated['symbol']),
                'category' => 'Other', // You can enhance this later with category selection
            ]);
        }

        Trade::create([
            'account_id' => $validated['account_id'],
            'symbol' => $validated['symbol'],
            'direction' => $validated['direction'],
            'entry_price' => $validated['entry_price'],
            'stop_loss' => $validated['stop_loss'],
            'take_profit' => $validated['take_profit'],
            'risk_percent' => $validated['risk_percent'],
            'reward_percent' => $validated['reward_percent'],
            'setup_image_path' => $path,
            'description' => $validated['description'],
            'mistakes' => $validated['mistakes'],
            'trade_date' => $validated['trade_date'],
            'status' => 'OPEN', // Default to OPEN
        ]);

        return redirect()->route('trades.index')->with('success', 'Trade created successfully!');
    }

    public function export(Account $account)
    {
        if ($account->user_id !== Auth::id()) {
            abort(403);
        }

        $trades = $account->trades()->orderBy('trade_date', 'desc')->get();
        $filename = "trades_account_{$account->id}_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Date', 'Symbol', 'Direction', 'Entry', 'Exit', 'PnL', 'Status'];

        $callback = function() use($trades, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($trades as $trade) {
                fputcsv($file, [
                    $trade->trade_date->format('Y-m-d H:i'),
                    $trade->symbol,
                    $trade->direction,
                    $trade->entry_price,
                    $trade->exit_price,
                    $trade->pnl,
                    $trade->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function edit(Trade $trade)
    {
        if ($trade->account->user_id !== Auth::id()) {
            abort(403);
        }
        return view('trades.edit', compact('trade'));
    }

    public function update(Request $request, Trade $trade)
    {
        if ($trade->account->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'exit_price' => 'required|numeric',
            'pnl' => 'required|numeric',
            'mistakes' => 'nullable|string',
            'status' => 'required|in:OPEN,CLOSED,PENDING',
        ]);

        $trade->update($validated);

        $trade->update($validated);

        return redirect()->route('trades.index')->with('success', 'Trade updated successfully!');
    }

    public function show(Trade $trade)
    {
        if ($trade->account->user_id !== Auth::id()) {
            abort(403);
        }
        return view('trades.show', compact('trade'));
    }

    public function destroy(Trade $trade)
    {
        if ($trade->account->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete the setup image if it exists
        if ($trade->setup_image_path) {
            Storage::disk('public')->delete($trade->setup_image_path);
        }

        $trade->delete();

        return redirect()->route('trades.index')->with('success', 'Trade deleted successfully!');
    }
}
