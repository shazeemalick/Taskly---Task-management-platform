<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-nm-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Taskly') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full font-sans antialiased text-slate-700 bg-nm-bg">
    <div class="min-h-full">
        @auth
            <nav class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-4">
                <div class="flex justify-between h-20 px-8 items-center bg-nm-bg shadow-nm-out rounded-3xl">
                    <div class="flex items-center">
                        <div class="flex items-center flex-shrink-0">
                            <span class="text-2xl font-bold tracking-tight text-indigo-600">Taskly</span>
                        </div>
                        <div class="hidden sm:-my-px sm:ml-10 sm:flex sm:space-x-8">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-nm-bg shadow-nm-in text-indigo-600' : 'text-slate-500 hover:text-slate-700' }}">
                                Dashboard
                            </a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <div class="px-4 py-2 rounded-2xl bg-nm-bg shadow-nm-in text-xs font-bold text-slate-500 uppercase tracking-wider">
                            {{ Auth::user()->role }}
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium text-slate-700">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="p-3 rounded-2xl bg-nm-bg shadow-nm-out hover:shadow-nm-in transition-all duration-300 group">
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        @endauth

        <main class="py-6">
            @yield('content')
        </main>
    </div>

    @if(session('success'))
        <div class="fixed bottom-8 right-8 px-6 py-4 bg-nm-bg shadow-nm-out rounded-2xl border-l-4 border-green-500 animate-bounce z-50">
            <p class="text-sm font-bold text-slate-700">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed bottom-8 right-8 px-6 py-4 bg-nm-bg shadow-nm-out rounded-2xl border-l-4 border-red-500 animate-pulse z-50">
            <p class="text-sm font-bold text-slate-700">{{ session('error') }}</p>
        </div>
    @endif

    @if(session('info'))
        <div class="fixed bottom-8 right-8 px-6 py-4 bg-nm-bg shadow-nm-out rounded-2xl border-l-4 border-indigo-500 z-50">
            <p class="text-sm font-bold text-slate-700">{{ session('info') }}</p>
        </div>
    @endif
</body>
</html>
