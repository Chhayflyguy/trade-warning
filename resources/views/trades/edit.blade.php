<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Complete Trade - Trading Journal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto bg-gray-800 rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold mb-6 text-center">Complete Trade: {{ $trade->symbol }}</h1>

            <div class="grid grid-cols-2 gap-4 mb-6 text-sm text-gray-400">
                <div>
                    <span class="block">Direction: <strong class="{{ $trade->direction === 'BUY' ? 'text-green-400' : 'text-red-400' }}">{{ $trade->direction }}</strong></span>
                    <span class="block">Entry: <strong>{{ $trade->entry_price }}</strong></span>
                </div>
                <div>
                    <span class="block">Stop Loss: <strong>{{ $trade->stop_loss }}</strong></span>
                    <span class="block">Take Profit: <strong>{{ $trade->take_profit }}</strong></span>
                </div>
            </div>

            <form action="{{ route('trades.update', $trade->id) }}" method="POST" x-data="{ 
                outcome: '{{ old('outcome', $trade->pnl >= 0 ? 'win' : 'loss') }}',
                exitPrice: {{ old('exit_price', $trade->exit_price ?? $trade->entry_price) }},
                pnl: {{ old('pnl', $trade->pnl ?? 0) }},
                tp: {{ $trade->take_profit }},
                sl: {{ $trade->stop_loss }},
                entry: {{ $trade->entry_price }},
                accountBalance: {{ $trade->account->balance }},
                riskPercent: {{ $trade->risk_percent }},
                rewardPercent: {{ $trade->reward_percent }},
                setOutcome(type) {
                    this.outcome = type;
                    if (type === 'win') {
                        this.exitPrice = this.tp;
                        this.pnl = (this.rewardPercent / 100) * this.accountBalance;
                    } else {
                        this.exitPrice = this.sl;
                        this.pnl = -(this.riskPercent / 100) * this.accountBalance;
                    }
                },
                calculatePnL() {
                    if (this.outcome === 'win') {
                        this.pnl = (this.rewardPercent / 100) * this.accountBalance;
                    } else {
                        this.pnl = -(this.riskPercent / 100) * this.accountBalance;
                    }
                }
            }">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="CLOSED">

                <!-- Win/Lose Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-3">Trade Outcome</label>
                    <div class="flex gap-4">
                        <button type="button" @click="setOutcome('win')" 
                            :class="outcome === 'win' ? 'bg-green-600 border-green-500' : 'bg-gray-700 border-gray-600'"
                            class="flex-1 border-2 rounded-lg px-6 py-3 font-bold transition-all hover:opacity-80">
                            ✓ Win
                        </button>
                        <button type="button" @click="setOutcome('loss')" 
                            :class="outcome === 'loss' ? 'bg-red-600 border-red-500' : 'bg-gray-700 border-gray-600'"
                            class="flex-1 border-2 rounded-lg px-6 py-3 font-bold transition-all hover:opacity-80">
                            ✗ Loss
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="exit_price" class="block text-sm font-medium text-gray-400 mb-2">Exit Price (Editable if manual close)</label>
                        <input type="number" step="0.01" name="exit_price" id="exit_price" x-model="exitPrice" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                    <div>
                        <label for="pnl" class="block text-sm font-medium text-gray-400 mb-2">PnL (Based on Risk/Reward %)</label>
                        <input type="number" step="0.01" name="pnl" id="pnl" x-model="pnl" readonly class="w-full bg-gray-600 border border-gray-600 rounded px-4 py-2 text-white cursor-not-allowed" required>
                        <p class="text-xs text-gray-500 mt-1">{{ $trade->account->balance ? 'Balance: $' . number_format($trade->account->balance, 2) : '' }}</p>
                    </div>
                </div>

                <div class="mb-6" id="mistakes-container">
                    <label for="mistakes" class="block text-sm font-medium text-gray-400 mb-2">Mistakes / Lessons (Optional)</label>
                    <textarea name="mistakes" id="mistakes" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white">{{ old('mistakes', $trade->mistakes) }}</textarea>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('trades.index') }}" class="px-6 py-2 text-gray-400 hover:text-white mr-4">Cancel</a>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-2 rounded transition-colors">Complete Trade</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const exitInput = document.getElementById('exit_price');
        const pnlInput = document.getElementById('pnl');
        const entryPrice = {{ $trade->entry_price }};
        const direction = "{{ $trade->direction }}";
        // Simple lot size assumption or just price diff? 
        // Since we don't track lot size in this simple version, we can't auto-calc PnL accurately in $ terms without it.
        // But we can auto-calc price difference.
        // Let's leave PnL manual for now as user might have fees/commissions.
        // Or we could try to estimate if we had lot size.
        
        // However, we can toggle mistakes visibility if PnL is negative.
        pnlInput.addEventListener('input', function() {
            const val = parseFloat(this.value);
            // Logic to highlight or show mistakes if negative could go here
        });
    </script>
</body>
</html>
