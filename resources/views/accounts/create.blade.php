<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account - Trading Journal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-xl mx-auto bg-gray-800 rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold mb-6 text-center">Create Trading Account</h1>

            @if ($errors->any())
                <div class="bg-red-500 text-white p-4 rounded mb-6">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('accounts.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Account Name</label>
                    <input type="text" name="name" id="name" placeholder="e.g. Main Account, Challenge Account" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                </div>

                <div class="mb-6">
                    <label for="balance" class="block text-sm font-medium text-gray-400 mb-2">Starting Balance</label>
                    <input type="number" step="0.01" name="balance" id="balance" placeholder="e.g. 10000" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="daily_target_percent" class="block text-sm font-medium text-gray-400 mb-2">Daily Target %</label>
                        <input type="number" step="0.01" name="daily_target_percent" id="daily_target_percent" placeholder="e.g. 1.0" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white">
                    </div>
                    <div>
                        <label for="max_daily_loss_percent" class="block text-sm font-medium text-gray-400 mb-2">Max Daily Loss %</label>
                        <input type="number" step="0.01" name="max_daily_loss_percent" id="max_daily_loss_percent" placeholder="e.g. 2.0" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white">
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('trades.index') }}" class="px-6 py-2 text-gray-400 hover:text-white mr-4">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-2 rounded transition-colors">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
