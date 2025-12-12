<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-background">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @if(config('app.env') !== 'testing')
        @if(file_exists(public_path('hot')))
            {{-- Development mode: Vite dev server running --}}
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @elseif(file_exists(public_path('build/manifest.json')))
            {{-- Production mode: Built assets available --}}
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            {{-- Fallback: Use regular CSS if no Vite setup --}}
            <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        @endif
    @endif
    @stack('styles')

    <!-- Scripts -->
    @stack('scripts')
</head>

<body class="h-full text-text-primary antialiased selection:bg-accent selection:text-white flex font-sans">

    <!-- Sidebar (Desktop) -->
    <aside class="hidden md:flex flex-col w-64 border-r border-surface-highlight fixed inset-y-0 z-50 bg-background">
        <div class="h-16 flex items-center px-6 border-b border-surface-highlight bg-background">
            <h1 class="text-xl font-bold tracking-tight text-accent">
                <a href="{{ Auth::check() ? route('feed') : route('top') }}">PingPong Q&A</a>
            </h1>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1 custom-scrollbar">
            @auth
            <a href="{{ route('feed') }}"
                class="{{ request()->routeIs('feed') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('feed') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                Feed
            </a>
            @endauth
            <a href="{{ route('recent') }}"
                class="{{ request()->routeIs('recent') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('recent') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Recent
            </a>
            
            <a href="{{ route('top') }}"
                class="{{ request()->routeIs('top') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('top') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                Top Questions
            </a>
            <a href="{{ route('tags.index') }}"
                class="{{ request()->routeIs('tags.*') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('tags.*') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Tags
            </a>

            @auth
                <div class="mt-8 mb-2 px-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    Your Space
                </div>
                <a href="{{ route('questions.create') }}"
                    class="text-accent hover:bg-accent/10 group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                    <svg class="mr-3 shrink-0 h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ask Question
                </a>
                <a href="{{ route('profile') }}"
                    class="{{ request()->routeIs('profile*') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                    <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('profile*') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profile
                </a>

                @if(Auth::user()->isAdmin() || Auth::user()->isModerator())
                    <div class="mt-8 mb-2 px-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                        Management
                    </div>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-purple-400 hover:bg-purple-400/10 group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                            <svg class="mr-3 shrink-0 h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Admin
                        </a>
                    @endif
                    @if(Auth::user()->isModerator())
                        <a href="{{ route('moderator.reports.index') }}"
                            class="text-orange-400 hover:bg-orange-400/10 group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                            <svg class="mr-3 shrink-0 h-5 w-5 text-orange-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Moderation
                        </a>
                    @endif
                @endif
            @endauth
        </nav>

        @auth
            <div class="border-t border-surface-highlight p-4 bg-background">
                <div class="flex items-center gap-3">
                    @if(Auth::user()->avatar_url)
                        <img src="{{ Auth::user()->avatar_url }}"
                            class="h-9 w-9 bg-surface-highlight object-cover border border-surface-highlight">
                    @else
                        <div
                            class="h-9 w-9 bg-surface-highlight flex items-center justify-center text-xs font-bold text-accent border border-surface-highlight">
                            {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-text-primary truncate">
                            {{ Auth::user()->display_name }}
                        </p>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="text-xs text-text-tertiary hover:text-text-primary transition-colors">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="border-t border-surface-highlight p-4 space-y-3 bg-background">
                <a href="{{ route('login') }}"
                    class="flex w-full items-center justify-center px-3 py-2 text-sm font-medium text-text-primary bg-surface-highlight hover:bg-zinc-700 transition-colors uppercase tracking-wide">Log
                    In</a>
                <a href="{{ route('register') }}"
                    class="flex w-full items-center justify-center px-3 py-2 text-sm font-medium text-white bg-accent hover:bg-accent-hover transition-colors uppercase tracking-wide">Sign
                    Up</a>
            </div>
        @endauth
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col md:ml-64 min-w-0">

        <!-- Top Header (Search + Mobile Menu) -->
        <header
            class="h-16 border-b border-surface-highlight flex items-center justify-between px-4 md:px-8 bg-background sticky top-0 z-40">
            <div class="flex items-center gap-4 flex-1">
                <!-- Mobile Menu Button (placeholder) -->
                <button class="md:hidden text-text-secondary hover:text-text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>

                <!-- Search -->
                <form action="{{ route('search') }}" method="GET" class="w-full">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-zinc-500 group-focus-within:text-accent transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q"
                            class="block w-full pl-10 pr-3 py-2 border border-zinc-800 bg-surface text-text-primary placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent text-sm transition-colors h-10"
                            placeholder="Search questions...">
                    </div>
                </form>
            </div>

            <!-- Right Actions (Mobile mostly) -->
            <div class="md:hidden flex items-center gap-2">
                <span class="text-accent font-bold">PingPong</span>
            </div>
        </header>

        <!-- Content Scrollable Area -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">
            <div class="max-w-5xl mx-auto">
                @yield('content')
            </div>
        </main>

    </div>

</body>

</html>