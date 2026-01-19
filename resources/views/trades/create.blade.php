<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Trade - Trading Journal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto bg-gray-800 rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold mb-6 text-center">Log New Trade</h1>

            @if ($errors->any())
                <div class="bg-red-500 text-white p-4 rounded mb-6">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('trades.store') }}" method="POST" enctype="multipart/form-data" id="tradeForm">
                @csrf

                <!-- Account Selector -->
                <div class="mb-6">
                    <label for="account_id" class="block text-sm font-medium text-gray-400 mb-2">Trading Account</label>
                    <select name="account_id" id="account_id" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white">
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }} ({{ number_format($acc->balance, 2) }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Buy/Sell Toggle -->
                <div class="mb-6 flex justify-center">
                    <div class="relative bg-gray-700 rounded-full p-1 flex">
                        <input type="radio" name="direction" value="BUY" id="buy" class="peer/buy hidden" checked>
                        <label for="buy" class="px-8 py-2 rounded-full cursor-pointer transition-colors peer-checked/buy:bg-green-500 peer-checked/buy:text-white text-gray-400 font-bold">BUY</label>
                        
                        <input type="radio" name="direction" value="SELL" id="sell" class="peer/sell hidden">
                        <label for="sell" class="px-8 py-2 rounded-full cursor-pointer transition-colors peer-checked/sell:bg-red-500 peer-checked/sell:text-white text-gray-400 font-bold">SELL</label>
                    </div>
                </div>

                <!-- Symbol & Date -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div x-data="{ 
                        showDropdown: false, 
                        searchQuery: '', 
                        symbols: {{ json_encode($savedSymbols ?? []) }},
                        filteredSymbols() {
                            if (!this.searchQuery) return this.symbols;
                            return this.symbols.filter(s => s.symbol.toLowerCase().includes(this.searchQuery.toLowerCase()));
                        },
                        selectSymbol(symbol) {
                            this.searchQuery = symbol;
                            this.showDropdown = false;
                        }
                    }">
                        <label for="symbol" class="block text-sm font-medium text-gray-400 mb-2">Symbol</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                name="symbol" 
                                id="symbol" 
                                x-model="searchQuery"
                                @focus="showDropdown = true"
                                @click.away="showDropdown = false"
                                placeholder="e.g. XAUUSD, EURUSD" 
                                class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white uppercase" 
                                required
                                autocomplete="off">
                            
                            <!-- Dropdown -->
                            <div x-show="showDropdown && (filteredSymbols().length > 0 || searchQuery.length > 0)" 
                                 class="absolute z-10 w-full mt-1 bg-gray-700 border border-gray-600 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                
                                <!-- Saved Symbols -->
                                <template x-for="sym in filteredSymbols()" :key="sym._id">
                                    <div @click="selectSymbol(sym.symbol)" 
                                         class="px-4 py-2 hover:bg-gray-600 cursor-pointer flex justify-between items-center">
                                        <span x-text="sym.symbol" class="font-bold"></span>
                                        <span x-text="sym.category" class="text-xs text-gray-400"></span>
                                    </div>
                                </template>
                                
                                <!-- Add New Option -->
                                <div x-show="searchQuery.length > 2 && !filteredSymbols().some(s => s.symbol.toLowerCase() === searchQuery.toLowerCase())" 
                                     class="px-4 py-2 bg-blue-900/30 text-blue-300 border-t border-gray-600">
                                    <span>Press Enter to add "</span><span x-text="searchQuery.toUpperCase()" class="font-bold"></span><span>" as new symbol</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="trade_date" class="block text-sm font-medium text-gray-400 mb-2">Date</label>
                        <input type="datetime-local" name="trade_date" id="trade_date" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                </div>

                <!-- Prices -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="entry_price" class="block text-sm font-medium text-gray-400 mb-2">Entry Price</label>
                        <input type="number" step="0.01" name="entry_price" id="entry_price" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                    <div>
                        <label for="stop_loss" class="block text-sm font-medium text-gray-400 mb-2">Stop Loss</label>
                        <input type="number" step="0.01" name="stop_loss" id="stop_loss" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                    <div>
                        <label for="take_profit" class="block text-sm font-medium text-gray-400 mb-2">Take Profit</label>
                        <input type="number" step="0.01" name="take_profit" id="take_profit" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                </div>

                <!-- Risk/Reward Display -->
                <div class="mb-6 p-4 bg-gray-700 rounded flex justify-between items-center">
                    <div>
                        <span class="text-gray-400 text-sm">Risk:</span>
                        <span id="risk_display" class="font-bold text-red-400 ml-1">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 text-sm">Reward:</span>
                        <span id="reward_display" class="font-bold text-green-400 ml-1">-</span>
                    </div>
                    <div>
                        <span class="text-gray-400 text-sm">RR Ratio:</span>
                        <span id="rr_display" class="font-bold text-blue-400 ml-1">-</span>
                    </div>
                </div>

                <!-- Hidden Inputs for Calculated Values (or user override) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="risk_percent" class="block text-sm font-medium text-gray-400 mb-2">Risk %</label>
                        <input type="number" step="0.01" name="risk_percent" id="risk_percent" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                    <div>
                        <label for="reward_percent" class="block text-sm font-medium text-gray-400 mb-2">Reward %</label>
                        <input type="number" step="0.01" name="reward_percent" id="reward_percent" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white" required>
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Setup Image</label>
                    <div id="drop-zone" class="border-2 border-dashed border-gray-600 rounded-lg p-8 text-center hover:border-blue-500 transition-colors cursor-pointer relative">
                        <input type="file" name="setup_image" id="setup_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        <div id="drop-zone-content">
                            <p class="text-gray-400">Drag & drop an image here, or click to select</p>
                        </div>
                        <img id="image-preview" class="hidden max-h-48 mx-auto mt-4 rounded" />
                    </div>
                </div>

                <!-- Description & Mistakes -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-400 mb-2">Description / Analysis</label>
                    <textarea name="description" id="description" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white"></textarea>
                </div>
                <div class="mb-6">
                    <label for="mistakes" class="block text-sm font-medium text-gray-400 mb-2">Mistakes / Lessons</label>
                    <textarea name="mistakes" id="mistakes" rows="3" class="w-full bg-gray-700 border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500 text-white"></textarea>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('trades.index') }}" class="px-6 py-2 text-gray-400 hover:text-white mr-4">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-2 rounded transition-colors">Save Trade</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-Calculation Logic
        const entryInput = document.getElementById('entry_price');
        const slInput = document.getElementById('stop_loss');
        const tpInput = document.getElementById('take_profit');
        const riskInput = document.getElementById('risk_percent');
        const rewardInput = document.getElementById('reward_percent');
        const riskDisplay = document.getElementById('risk_display');
        const rewardDisplay = document.getElementById('reward_display');
        const rrDisplay = document.getElementById('rr_display');
        const directionInputs = document.getElementsByName('direction');

        function calculateRR() {
            const entry = parseFloat(entryInput.value);
            const sl = parseFloat(slInput.value);
            const tp = parseFloat(tpInput.value);
            let direction = 'BUY';
            
            for (const radio of directionInputs) {
                if (radio.checked) {
                    direction = radio.value;
                    break;
                }
            }

            if (!isNaN(entry) && !isNaN(sl) && !isNaN(tp)) {
                let risk, reward;

                if (direction === 'BUY') {
                    risk = entry - sl;
                    reward = tp - entry;
                } else {
                    risk = sl - entry;
                    reward = entry - tp;
                }

                if (risk > 0 && reward > 0) {
                    const rr = reward / risk;
                    
                    // Update displays
                    riskDisplay.textContent = risk.toFixed(2);
                    rewardDisplay.textContent = reward.toFixed(2);
                    rrDisplay.textContent = '1 : ' + rr.toFixed(2);

                    // Auto-fill percentages (Assuming 1% risk per trade for simplicity, or user inputs it)
                    // Actually, the prompt asks for inputs for Risk % and Reward %.
                    // If we assume a standard risk (e.g. 1%), we can calc reward %.
                    // But usually Risk % is decided by the user (e.g. I risk 1% of account).
                    // So we can't auto-calc Risk % from price alone without position size.
                    // However, we can calculate the Reward % based on the Risk % and RR.
                    // Reward % = Risk % * RR.
                    
                    const riskPct = parseFloat(riskInput.value);
                    if (!isNaN(riskPct)) {
                        const rewardPct = riskPct * rr;
                        rewardInput.value = rewardPct.toFixed(2);
                    }
                } else {
                    rrDisplay.textContent = 'Invalid';
                }
            }
        }

        [entryInput, slInput, tpInput, riskInput].forEach(input => {
            input.addEventListener('input', calculateRR);
        });

        for (const radio of directionInputs) {
            radio.addEventListener('change', calculateRR);
        }

        // Image Drag & Drop
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('setup_image');
        const imagePreview = document.getElementById('image-preview');
        const dropZoneContent = document.getElementById('drop-zone-content');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    dropZoneContent.classList.add('hidden');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Drag effects
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('border-blue-500', 'bg-gray-700');
        }

        function unhighlight(e) {
            dropZone.classList.remove('border-blue-500', 'bg-gray-700');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            
            // Trigger change event manually
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    </script>
</body>
</html>
