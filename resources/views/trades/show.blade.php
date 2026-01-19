<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trade Details - {{ $trade->symbol }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold flex items-center">
                    <span class="mr-4">{{ $trade->symbol }}</span>
                    <span class="px-3 py-1 rounded text-sm font-bold {{ $trade->direction === 'BUY' ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                        {{ $trade->direction }}
                    </span>
                </h1>
                <a href="{{ route('trades.index') }}" class="text-gray-400 hover:text-white transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Details -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Stats Card -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-300 border-b border-gray-700 pb-2">Trade Performance</h2>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div>
                                <span class="block text-gray-500 text-sm">Status</span>
                                <span class="font-bold {{ $trade->status === 'OPEN' ? 'text-blue-400' : ($trade->status === 'CLOSED' ? 'text-gray-300' : 'text-yellow-400') }}">
                                    {{ $trade->status }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">PnL</span>
                                <span class="font-bold text-xl {{ $trade->pnl >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                    {{ $trade->pnl !== null ? '$' . number_format($trade->pnl, 2) : '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Entry Price</span>
                                <span class="font-mono">{{ $trade->entry_price }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Exit Price</span>
                                <span class="font-mono">{{ $trade->exit_price ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Stop Loss</span>
                                <span class="font-mono text-red-400">{{ $trade->stop_loss }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Take Profit</span>
                                <span class="font-mono text-green-400">{{ $trade->take_profit }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Risk %</span>
                                <span>{{ $trade->risk_percent }}%</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-sm">Reward %</span>
                                <span>{{ $trade->reward_percent }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Setup Image -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-300 border-b border-gray-700 pb-2">Setup Chart</h2>
                        @if($trade->setup_image_path)
                            <div class="rounded-lg overflow-hidden border border-gray-700">
                                <img src="{{ asset('storage/' . $trade->setup_image_path) }}" alt="Trade Setup" class="w-full h-auto object-contain">
                            </div>
                        @else
                            <div class="h-48 bg-gray-700/30 rounded-lg flex items-center justify-center text-gray-500 border border-dashed border-gray-600">
                                No setup image uploaded
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Sidebar: Description & Mistakes -->
                <div class="space-y-8">
                    
                    <!-- Description -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-300 border-b border-gray-700 pb-2">Description</h2>
                        <p class="text-gray-400 whitespace-pre-line">{{ $trade->description ?: 'No description provided.' }}</p>
                    </div>

                    <!-- Mistakes / Lessons -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border {{ $trade->mistakes ? 'border-red-500/30' : 'border-transparent' }}">
                        <h2 class="text-xl font-semibold mb-4 text-gray-300 border-b border-gray-700 pb-2 flex items-center">
                            <span class="mr-2">Mistakes & Lessons</span>
                            @if($trade->mistakes)
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @endif
                        </h2>
                        @if($trade->mistakes)
                            <div class="bg-red-900/20 p-4 rounded text-red-200 whitespace-pre-line">
                                {{ $trade->mistakes }}
                            </div>
                        @else
                            <p class="text-gray-500 italic">No mistakes recorded for this trade. Good job!</p>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
                        <h2 class="text-xl font-semibold mb-4 text-gray-300 border-b border-gray-700 pb-2">Actions</h2>
                        <div class="flex flex-col space-y-3">
                            @if($trade->status !== 'CLOSED')
                                <a href="{{ route('trades.edit', $trade->id) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center transition-colors">
                                    Complete / Edit Trade
                                </a>
                            @else
                                <a href="{{ route('trades.edit', $trade->id) }}" class="w-full bg-gray-700 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-center transition-colors">
                                    Edit Details
                                </a>
                            @endif
                            
                            <form action="{{ route('trades.destroy', $trade->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this trade? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-center transition-colors">
                                    Delete Trade
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
