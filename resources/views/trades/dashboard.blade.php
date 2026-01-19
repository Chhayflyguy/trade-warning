<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Trading Journal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Alpine.js is included in app.js usually, but if not, we might need it. Assuming Breeze installed it. -->
</head>
<body class="bg-gray-900 text-white font-sans antialiased" x-data="{ tab: 'overview' }">
    <div class="container mx-auto px-4 py-8">
        <!-- Header & Account Selector -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <h1 class="text-3xl font-bold">Trading Dashboard</h1>
            <div class="flex items-center space-x-4">
                <form action="{{ route('trades.index') }}" method="GET" class="flex items-center">
                    <select name="account_id" onchange="this.form.submit()" class="bg-gray-800 border border-gray-700 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white">
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}" {{ $account && $account->id == $acc->id ? 'selected' : '' }}>
                                {{ $acc->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('trades.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded transition-colors">+ Log Trade</a>
                <a href="{{ route('accounts.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-4 py-2 rounded transition-colors">+ New Account</a>
                @if($account)
                    <a href="{{ route('trades.export', $account->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded transition-colors">Export CSV</a>
                @endif
            </div>
        </div>

        @if(!$account)
            <div class="text-center py-20">
                <p class="text-gray-400 text-xl">Please select or create a trading account to view stats.</p>
            </div>
        @else

            <!-- Tabs Navigation -->
            <div class="flex space-x-4 mb-8 border-b border-gray-700">
                <button @click="tab = 'overview'" :class="{ 'border-blue-500 text-blue-400': tab === 'overview', 'border-transparent text-gray-400 hover:text-gray-300': tab !== 'overview' }" class="py-2 px-4 border-b-2 font-medium transition-colors focus:outline-none">Overview</button>
                <button @click="tab = 'calendar'" :class="{ 'border-blue-500 text-blue-400': tab === 'calendar', 'border-transparent text-gray-400 hover:text-gray-300': tab !== 'calendar' }" class="py-2 px-4 border-b-2 font-medium transition-colors focus:outline-none">Calendar</button>
                <button @click="tab = 'tradelog'" :class="{ 'border-blue-500 text-blue-400': tab === 'tradelog', 'border-transparent text-gray-400 hover:text-gray-300': tab !== 'tradelog' }" class="py-2 px-4 border-b-2 font-medium transition-colors focus:outline-none">Trade Log</button>
            </div>

            <!-- Overview Tab -->
            <div x-show="tab === 'overview'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                <!-- Daily Targets -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Daily Target Progress -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h3 class="text-lg font-semibold mb-4 text-gray-300">Daily Target</h3>
                        <div class="flex justify-between mb-2">
                            <span class="text-2xl font-bold {{ $dailyStats['todayPnL'] >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                ${{ number_format($dailyStats['todayPnL'], 2) }}
                            </span>
                            <span class="text-gray-400">Target: ${{ number_format($dailyStats['dailyTarget'], 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-4">
                            <div class="bg-green-500 h-4 rounded-full transition-all duration-500" style="width: {{ min($dailyStats['targetProgress'], 100) }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">{{ number_format($dailyStats['targetProgress'], 1) }}% of daily goal</p>
                    </div>

                    <!-- Max Daily Loss -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h3 class="text-lg font-semibold mb-4 text-gray-300">Max Daily Loss</h3>
                        <div class="flex justify-between mb-2">
                            <span class="text-2xl font-bold {{ $dailyStats['lossWarning'] ? 'text-red-400' : 'text-gray-400' }}">
                                ${{ number_format(abs($dailyStats['todayPnL']), 2) }}
                            </span>
                            <span class="text-gray-400">Limit: ${{ number_format($dailyStats['maxDailyLoss'], 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-4">
                            @php
                                $lossPercent = $dailyStats['maxDailyLoss'] > 0 ? (abs($dailyStats['todayPnL']) / $dailyStats['maxDailyLoss']) * 100 : 0;
                                $lossPercent = min($lossPercent, 100);
                            @endphp
                            <div class="h-4 rounded-full transition-all duration-500 {{ $lossPercent >= 100 ? 'bg-red-500' : ($lossPercent >= 75 ? 'bg-orange-500' : 'bg-yellow-500') }}" style="width: {{ $lossPercent }}%"></div>
                        </div>
                        <p class="text-xs mt-2 {{ $dailyStats['lossWarning'] ? 'text-red-400 font-bold' : 'text-gray-500' }}">
                            {{ $dailyStats['lossWarning'] ? '⚠️ STOP TRADING - Limit Exceeded!' : number_format($lossPercent, 1) . '% of max loss' }}
                        </p>
                    </div>
                </div>

                <!-- Equity Curve -->
                <div class="bg-gray-800 rounded-lg p-6 shadow-lg mb-8">
                    <h3 class="text-lg font-semibold mb-4 text-gray-300">Equity Curve</h3>
                    <canvas id="equityChart" height="100"></canvas>
                </div>
            </div>

            <!-- Calendar Tab -->
            <div x-show="tab === 'calendar'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                    <h3 class="text-lg font-semibold mb-4 text-gray-300">PnL Calendar</h3>
                    <div class="grid grid-cols-7 gap-2 text-center mb-2">
                        <div class="text-gray-500 text-sm">Sun</div>
                        <div class="text-gray-500 text-sm">Mon</div>
                        <div class="text-gray-500 text-sm">Tue</div>
                        <div class="text-gray-500 text-sm">Wed</div>
                        <div class="text-gray-500 text-sm">Thu</div>
                        <div class="text-gray-500 text-sm">Fri</div>
                        <div class="text-gray-500 text-sm">Sat</div>
                    </div>
                    <div class="grid grid-cols-7 gap-2">
                        @php
                            $startOfMonth = now()->startOfMonth();
                            $endOfMonth = now()->endOfMonth();
                            $startDayOfWeek = $startOfMonth->dayOfWeek;
                            $daysInMonth = $startOfMonth->daysInMonth;
                        @endphp

                        <!-- Empty cells for previous month -->
                        @for($i = 0; $i < $startDayOfWeek; $i++)
                            <div class="h-24 bg-gray-900/50 rounded"></div>
                        @endfor

                        <!-- Days -->
                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $dateStr = $startOfMonth->copy()->addDays($day - 1)->format('Y-m-d');
                                $pnl = $calendarData[$dateStr] ?? 0;
                                $hasTrade = isset($calendarData[$dateStr]);
                                $bgColor = 'bg-gray-700';
                                if ($hasTrade) {
                                    $bgColor = $pnl >= 0 ? 'bg-green-900/50 border border-green-600' : 'bg-red-900/50 border border-red-600';
                                }
                            @endphp
                            <div class="h-24 {{ $bgColor }} rounded p-2 flex flex-col justify-between hover:bg-opacity-75 transition-colors">
                                <span class="text-gray-400 text-xs">{{ $day }}</span>
                                @if($hasTrade)
                                    <span class="font-bold {{ $pnl >= 0 ? 'text-green-400' : 'text-red-400' }} text-sm">
                                        ${{ number_format($pnl, 0) }}
                                    </span>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Trade Log Tab -->
            <div x-show="tab === 'tradelog'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                <div class="bg-gray-800 rounded-lg p-6 shadow-lg overflow-x-auto">
                    <h3 class="text-lg font-semibold mb-4 text-gray-300">Trade History</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 border-b border-gray-700">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Symbol</th>
                                <th class="py-3 px-4">Direction</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Entry</th>
                                <th class="py-3 px-4">Exit</th>
                                <th class="py-3 px-4">PnL</th>
                                <th class="py-3 px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            @foreach($account->trades()->orderBy('trade_date', 'desc')->get() as $trade)
                                <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition-colors">
                                    <td class="py-3 px-4">{{ $trade->trade_date->format('M d, H:i') }}</td>
                                    <td class="py-3 px-4 font-bold">{{ $trade->symbol }}</td>
                                    <td class="py-3 px-4">
                                        <span class="{{ $trade->direction === 'BUY' ? 'text-green-400' : 'text-red-400' }} font-bold">
                                            {{ $trade->direction }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded text-xs font-bold 
                                            {{ $trade->status === 'OPEN' ? 'bg-blue-900 text-blue-300' : 
                                               ($trade->status === 'CLOSED' ? 'bg-gray-700 text-gray-300' : 'bg-yellow-900 text-yellow-300') }}">
                                            {{ $trade->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">{{ $trade->entry_price }}</td>
                                    <td class="py-3 px-4">{{ $trade->exit_price ?? '-' }}</td>
                                    <td class="py-3 px-4 font-bold {{ $trade->pnl >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $trade->pnl !== null ? '$' . number_format($trade->pnl, 2) : '-' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('trades.show', $trade->id) }}" class="text-gray-400 hover:text-white text-sm font-bold">View</a>
                                            @if($trade->status === 'OPEN' || $trade->status === 'PENDING')
                                                <a href="{{ route('trades.edit', $trade->id) }}" class="text-blue-400 hover:text-blue-300 text-sm font-bold">Complete</a>
                                            @endif
                                            <form action="{{ route('trades.destroy', $trade->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this trade?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-bold">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                const ctx = document.getElementById('equityChart').getContext('2d');
                const equityData = @json($equityCurve);
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: equityData.map(d => d.date),
                        datasets: [{
                            label: 'Account Balance',
                            data: equityData.map(d => d.balance),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.1)'
                                },
                                ticks: {
                                    color: '#9ca3af'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#9ca3af'
                                }
                            }
                        }
                    }
                });
            </script>
        @endif
    </div>
</body>
</html>
