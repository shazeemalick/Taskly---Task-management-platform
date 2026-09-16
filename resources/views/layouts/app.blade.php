<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Taskly') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <!-- Frappe Gantt -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.css">
    <script src="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.min.js"></script>
    <!-- html2canvas and jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <div class="app-wrapper">
        @auth
            <nav class="nav-bar">
                <div class="container">
                    <div class="nav-left">
                        <div class="nav-brand">Taskly</div>
                        <div class="nav-links">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">Profile</a>
                        </div>
                    </div>
                    <div class="nav-actions">
                        <!-- Notifications Dropdown -->
                        <div x-data="{ open: false }" style="position: relative;">
                            <button @click="open = !open" @click.outside="open = false" style="background: none; border: none; cursor: pointer; position: relative; color: var(--color-text-muted); display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.2s ease;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span style="position: absolute; top: 0; right: 0; width: 18px; height: 18px; background-color: var(--color-danger); color: white; border-radius: 50%; font-size: 0.65rem; font-weight: 900; display: flex; align-items: center; justify-content: center; border: 2px solid var(--color-surface);">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>

                            <!-- Dropdown Panel -->
                            <div x-show="open" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 0.5rem; width: 350px; background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--border-radius-lg); box-shadow: var(--shadow-lg); z-index: 100; overflow: hidden;" x-transition>
                                <div style="padding: 1rem; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center;">
                                    <h3 style="font-size: 0.875rem; font-weight: 800; color: var(--color-text-main); margin: 0; text-transform: uppercase; letter-spacing: 0.1em;">Tactical Alerts</h3>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <form action="{{ route('notifications.read') }}" method="POST">
                                            @csrf
                                            <button type="submit" style="background: none; border: none; font-size: 0.65rem; font-weight: 800; color: var(--color-primary); cursor: pointer; text-transform: uppercase; letter-spacing: 0.1em;">Mark All Read</button>
                                        </form>
                                    @endif
                                </div>
                                <div style="max-height: 400px; overflow-y: auto;">
                                    @forelse(Auth::user()->unreadNotifications as $notification)
                                        <div style="padding: 1rem; border-bottom: 1px solid var(--color-border); background-color: var(--color-bg); transition: background-color 0.2s ease;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                                <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em;">{{ $notification->data['title'] }}</span>
                                                <span style="font-size: 0.65rem; font-weight: 700; color: var(--color-text-muted);">{{ $notification->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-main); margin: 0; line-height: 1.4;">{{ $notification->data['message'] }}</p>
                                        </div>
                                    @empty
                                        <div style="padding: 2rem 1rem; text-align: center;">
                                            <p style="font-size: 0.75rem; font-weight: 700; color: var(--color-text-muted); font-style: italic; margin: 0;">No active tactical alerts.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <span class="role-badge">{{ Auth::user()->role }}</span>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-icon danger">
                                <!-- logout icon svg -->
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        @endauth

        <main class="main-content">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

    @if(session('success'))
        <div class="toast-container">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="toast-container">
            <div class="alert alert-error">{{ session('error') }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="toast-container">
            <div class="alert alert-info">{{ session('info') }}</div>
        </div>
    @endif
</body>
</html>
