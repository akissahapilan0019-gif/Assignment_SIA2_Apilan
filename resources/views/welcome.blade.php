<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Welcome</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="antialiased bg-violet-300">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen selection:bg-violet-500 selection:text-white">
            
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-violet-900 hover:text-violet-700 focus:outline focus:outline-2 focus:rounded-sm focus:outline-violet-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-violet-900 hover:text-violet-700 focus:outline focus:outline-2 focus:rounded-sm focus:outline-violet-500">Log in</a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-violet-900 hover:text-violet-700 focus:outline focus:outline-2 focus:rounded-sm focus:outline-violet-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="max-w-2xl mx-auto p-12 bg-white rounded-3xl shadow-xl text-center">
                <div class="flex justify-center mb-8">
                    <div class="h-32 w-32 bg-white border-4 border-violet-600 rounded-full flex items-center justify-center shadow-md overflow-hidden">
                        <a href="/" class="flex items-center justify-center w-full h-full p-2">
                            <img src="{{ asset('image/logo-new.png') }}" 
                                 alt="Logo" 
                                 class="w-full h-full object-contain" />
                        </a>
                    </div>
                </div>

                <h1 class="text-4xl font-bold text-violet-900 mb-4 uppercase tracking-tight">
                    Welcome User!
                </h1>
                
                <p class="text-lg text-gray-600 mb-10 leading-relaxed">
                    Access your personalized dashboard and manage your projects with ease.
                </p>

                <div class="flex justify-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-12 py-4 bg-violet-600 text-white font-bold rounded-xl shadow-lg hover:bg-violet-800 transition-all transform hover:scale-105">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-12 py-4 bg-violet-600 text-white font-bold rounded-xl shadow-lg hover:bg-violet-800 transition-all transform hover:scale-105">
                            Get Started
                        </a>
                    @endauth
                </div>

                <div class="mt-12 pt-8 border-t border-gray-100 text-xs text-violet-900 opacity-60">
                    Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                </div>
            </div>
        </div>
    </body>
</html>