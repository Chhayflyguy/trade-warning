<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Trading Journal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #2d1b4e 0%, #1a103c 100%);
            background-image: url('https://images.unsplash.com/photo-1518066000714-58c45f1a2c0a?q=80&w=2070&auto=format&fit=crop'); /* Fallback/Placeholder Winter Night Image */
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .input-underlined {
            background: transparent;
            border: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            color: white;
            padding: 10px 0;
            width: 100%;
            outline: none;
            transition: border-color 0.3s;
        }
        .input-underlined:focus {
            border-bottom-color: white;
            ring: 0;
        }
        .input-underlined::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        /* Remove default browser autofill background */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px #4a3b69 inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center p-4" x-data="{ isLogin: true }">
    
    <div class="glass-card rounded-3xl p-8 md:p-12 w-full max-w-md relative overflow-hidden">
        <!-- Decorative Elements inside card if needed -->
        
        <!-- Login Form -->
        <div x-show="isLogin" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
            <h2 class="text-3xl font-bold text-white text-center mb-10">Login</h2>
            
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div class="space-y-1">
                    <label for="email" class="block text-sm font-medium text-white">Email</label>
                    <input id="email" name="email" type="email" required class="input-underlined" placeholder="">
                    @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1">
                    <label for="password" class="block text-sm font-medium text-white">Password</label>
                    <input id="password" name="password" type="password" required class="input-underlined" placeholder="">
                    @error('password') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between text-sm text-white">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded bg-white/20">
                        <label for="remember_me" class="ml-2">Remember Me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="font-bold hover:underline">Forget Password</a>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-white text-gray-900 font-bold py-3 px-4 rounded-full hover:bg-gray-100 transition-colors shadow-lg">
                        Log in
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-white text-sm">
                <p>
                    Don't have a account 
                    <button @click="isLogin = false" class="font-bold hover:underline">Register</button>
                </p>
            </div>
        </div>

        <!-- Register Form -->
        <div x-show="!isLogin" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
            <h2 class="text-3xl font-bold text-white text-center mb-10">Register</h2>
            
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                
                <div class="space-y-1">
                    <label for="name" class="block text-sm font-medium text-white">Full Name</label>
                    <input id="name" name="name" type="text" required class="input-underlined" placeholder="">
                    @error('name') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1">
                    <label for="reg_email" class="block text-sm font-medium text-white">Email</label>
                    <input id="reg_email" name="email" type="email" required class="input-underlined" placeholder="">
                    @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1">
                    <label for="reg_password" class="block text-sm font-medium text-white">Password</label>
                    <input id="reg_password" name="password" type="password" required class="input-underlined" placeholder="">
                    @error('password') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1">
                    <label for="password_confirmation" class="block text-sm font-medium text-white">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="input-underlined" placeholder="">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-white text-gray-900 font-bold py-3 px-4 rounded-full hover:bg-gray-100 transition-colors shadow-lg">
                        Register
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-white text-sm">
                <p>
                    Already have an account? 
                    <button @click="isLogin = true" class="font-bold hover:underline">Log in</button>
                </p>
            </div>
        </div>

    </div>
</body>
</html>
