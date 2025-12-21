<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-background">

<head>
    <script>document.documentElement.dataset.theme=localStorage.getItem('pingpong-theme')||'dark';document.documentElement.dataset.accent=localStorage.getItem('pingpong-accent')||'blue'</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @auth
        <meta name="user-id" content="{{ Auth::id() }}">
    @endauth

    @if(config('app.env') !== 'testing')
        @if(file_exists(public_path('hot')))
            {{-- Development mode: Vite dev server running --}}
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @elseif(file_exists(public_path('build/manifest.json')))
            {{-- Production mode: Built assets available --}}
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            {{-- Fallback: Use regular CSS and JS if no Vite setup --}}
            <link href="{{ asset('css/app.css') }}" rel="stylesheet">
            <script src="{{ asset('js/app.js') }}" defer></script>
        @endif
    @endif
    @stack('styles')

    @stack('scripts')
</head>

<body class="h-full text-text-primary antialiased selection:bg-accent selection:text-white flex font-sans">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity opacity-0" aria-hidden="true"></div>

    <aside id="sidebar" class="flex flex-col w-64 border-r border-surface-highlight fixed inset-y-0 z-50 bg-background transition-transform duration-300 -translate-x-full md:translate-x-0">
        <div class="h-16 flex items-center px-6 border-b border-surface-highlight bg-background justify-between">
            <h1 class="text-xl font-bold tracking-tight text-accent flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor">
                        <path d="M240 196a16 16 0 0 0-6.65-11.7l-38-27.15l17-16.95a39.67 39.67 0 0 0 11-35.79a99.52 99.52 0 0 0-35.4-57.89A101.93 101.93 0 0 0 122.58 24A100.29 100.29 0 0 0 24 122.58a102.12 102.12 0 0 0 22.55 65.28a99.52 99.52 0 0 0 57.89 35.4a39.68 39.68 0 0 0 35.79-11l16.95-17l27.15 38A16 16 0 0 0 196 240c.44 0 .88.05 1.32.05a16 16 0 0 0 11.31-4.69l26.64-26.64A16 16 0 0 0 240 196M59 177.83a86.09 86.09 0 0 1-19-55A84.27 84.27 0 0 1 122.8 40a86.28 86.28 0 0 1 55 19a85.08 85.08 0 0 1 18.78 21.1L80.1 196.58A85.08 85.08 0 0 1 59 177.83M197.35 224l-32.63-45.69a8 8 0 0 0-5.85-3.32h-.66a8 8 0 0 0-5.66 2.34l-23.63 23.63a23.68 23.68 0 0 1-21.36 6.63a80.3 80.3 0 0 1-12.3-3.5l108.8-108.8a80.63 80.63 0 0 1 3.5 12.3a23.67 23.67 0 0 1-6.63 21.36l-23.63 23.6a8 8 0 0 0 1 12.17l45.7 32.63Z" />
                    </svg>
                    PingPong Q&A
                </a>
            </h1>
            <button id="sidebar-close" class="md:hidden text-text-secondary hover:text-text-primary focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1 custom-scrollbar">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('home') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Home
            </a>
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
            <div class="mt-8 mb-2 px-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                Info
            </div>
            <a href="{{ route('pages.about') }}"
                class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('pages.about') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor">
                    <path
                        d="M240 196a16 16 0 0 0-6.65-11.7l-38-27.15l17-16.95a39.67 39.67 0 0 0 11-35.79a99.52 99.52 0 0 0-35.4-57.89A101.93 101.93 0 0 0 122.58 24A100.29 100.29 0 0 0 24 122.58a102.12 102.12 0 0 0 22.55 65.28a99.52 99.52 0 0 0 57.89 35.4a39.68 39.68 0 0 0 35.79-11l16.95-17l27.15 38A16 16 0 0 0 196 240c.44 0 .88.05 1.32.05a16 16 0 0 0 11.31-4.69l26.64-26.64A16 16 0 0 0 240 196M59 177.83a86.09 86.09 0 0 1-19-55A84.27 84.27 0 0 1 122.8 40a86.28 86.28 0 0 1 55 19a85.08 85.08 0 0 1 18.78 21.1L80.1 196.58A85.08 85.08 0 0 1 59 177.83M197.35 224l-32.63-45.69a8 8 0 0 0-5.85-3.32h-.66a8 8 0 0 0-5.66 2.34l-23.63 23.63a23.68 23.68 0 0 1-21.36 6.63a80.3 80.3 0 0 1-12.3-3.5l108.8-108.8a80.63 80.63 0 0 1 3.5 12.3a23.67 23.67 0 0 1-6.63 21.36l-23.63 23.6a8 8 0 0 0 1 12.17l45.7 32.63Z" />
                </svg>
                About
            </a>
            <a href="{{ route('pages.features') }}"
                class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('pages.features') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }} aria-hidden="
                    true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 5h6m-6 4h6M10 3v4h4V3h-4Z" />
                </svg>

                Features
            </a>
            <a href="{{ route('pages.contact') }}"
                class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('pages.contact') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M15.5 12.25a.75.75 0 0 0-.75-.75h-5a.75.75 0 0 0-.75.75v.5c0 1 1.383 1.75 3.25 1.75s3.25-.75 3.25-1.75v-.5z"
                        fill="currentColor" />
                    <path d="M14 8.745C14 7.78 13.217 7 12.25 7s-1.75.779-1.75 1.745a1.75 1.75 0 1 0 3.5 0z"
                        fill="currentColor" />
                    <path
                        d="M4 4.5A2.5 2.5 0 0 1 6.5 2H18a2.5 2.5 0 0 1 2.5 2.5v14.25a.75.75 0 0 1-.75.75H5.5a1 1 0 0 0 1 1h13.25a.75.75 0 0 1 0 1.5H6.5A2.5 2.5 0 0 1 4 19.5v-15zm1.5 0V18H19V4.5a1 1 0 0 0-1-1H6.5a1 1 0 0 0-1 1z"
                        fill="currentColor" />

                </svg>
                Contacts
            </a>
            <a href="{{ route('pages.faq') }}"
                class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('pages.faq') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 14">
                    <circle cx="7" cy="7" r="6.5" fill="none" stroke-linecap="round" stroke="currentColor" />
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        d="M5.5 5.5A1.5 1.5 0 1 1 7 7v1" />
                    <path fill="currentColor" d="M7 9.5a.75.75 0 1 0 .75.75A.76.76 0 0 0 7 9.5Z" />
                </svg>
                FAQ
            </a>

            @auth
                <div class="mt-8 mb-2 px-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    Your Space
                </div>
                <a href="{{ route('questions.mine') }}"
                    class="{{ request()->routeIs('questions.mine') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                    <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('questions.mine') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Your Questions
                </a>
                <a href="{{ route('answers.mine') }}"
                    class="{{ request()->routeIs('answers.mine') ? 'bg-surface-highlight text-text-primary' : 'text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary' }} group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors">
                    <svg class="mr-3 shrink-0 h-5 w-5 {{ request()->routeIs('answers.mine') ? 'text-accent' : 'text-zinc-500 group-hover:text-text-primary' }}"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Your Answers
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

            {{-- Theme Toggle --}}
            <div class="mt-8 mb-2 px-3 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                Appearance
            </div>
            <button id="theme-toggle"
                class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors w-full text-left">
                <svg id="theme-icon-sun" class="mr-3 shrink-0 h-5 w-5 text-zinc-500 group-hover:text-text-primary"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg id="theme-icon-moon" class="mr-3 shrink-0 h-5 w-5 text-zinc-500 group-hover:text-text-primary hidden"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <span id="theme-toggle-text">Dark Theme</span>
            </button>
            <div class="text-text-secondary hover:bg-surface-highlight/50 hover:text-text-primary group flex items-center px-3 py-2 text-sm font-medium uppercase tracking-wide transition-colors w-full">
                <svg class="mr-3 shrink-0 h-5 w-5 text-zinc-500 group-hover:text-text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
                <select id="accent-select" class="flex-1 bg-transparent text-text-secondary group-hover:text-text-primary text-sm font-medium uppercase tracking-wide focus:outline-none cursor-pointer appearance-none">
                    <option value="blue">Blue</option>
                    <option value="orange">Orange</option>
                    <option value="green">Green</option>
                    <option value="purple">Purple</option>
                    <option value="red">Red</option>
                </select>
                <svg class="h-4 w-4 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </nav>

        @guest
            <div class="border-t border-surface-highlight p-4 space-y-3 bg-background">
                <a href="{{ route('login') }}"
                    class="flex w-full items-center justify-center px-3 py-2 text-sm font-medium text-text-primary bg-surface-highlight hover:bg-zinc-700 transition-colors uppercase tracking-wide">Log
                    In</a>
                <a href="{{ route('register') }}"
                    class="flex w-full items-center justify-center px-3 py-2 text-sm font-medium text-white bg-accent hover:bg-accent-hover transition-colors uppercase tracking-wide">Sign
                    Up</a>
            </div>
        @endguest
    </aside>

    <div class="flex-1 flex flex-col md:ml-64 min-w-0">

        <header
            class="h-16 border-b border-surface-highlight flex items-center justify-between px-4 md:px-8 bg-background sticky top-0 z-40">

            <div class="flex items-center gap-4 flex-1">
                <button id="sidebar-toggle" class="md:hidden text-text-secondary hover:text-text-primary focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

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
                            class="block w-full pl-10 pr-3 py-2 border border-zinc-800 bg-surface text-text-primary placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent text-sm transition-colors h-10 rounded-md"
                            placeholder="Search questions...">
                    </div>
                </form>
            </div>

            <div class="flex items-center gap-4 ml-4 flex-wrap">
                @auth
                    @if(!Auth::user()->isBlocked() && !Auth::user()->isSuspended())
                        <x-button href="{{ route('questions.create') }}" variant="primary" class="inline-flex items-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            <svg class="shrink-0 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="hidden md:inline">Ask Question</span>
                        </x-button>
                    @endif

                    <div class="relative">
                        <button id="notification-btn"
                            class="relative p-2 text-text-secondary hover:text-accent transition-colors focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>

                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span
                                    class="absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-red-500 rounded-full border-2 border-background">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div id="notification-dropdown"
                            class="hidden absolute right-0 mt-2 w-80 bg-surface border border-surface-highlight rounded-lg shadow-xl z-50 overflow-hidden">

                            <div
                                class="px-4 py-3 border-b border-surface-highlight flex justify-between items-center bg-background">
                                <span class="font-bold text-text-primary text-sm">Notifications</span>
                                @if(isset($unreadCount) && $unreadCount > 0)
                                    <span class="text-xs text-accent font-semibold">{{ $unreadCount }} new</span>
                                @endif
                            </div>

                            <div class="max-h-64 overflow-y-auto custom-scrollbar">
                                @if(isset($globalNotifications) && $globalNotifications->count() > 0)
                                    @foreach($globalNotifications as $notification)
                                        @include('partials.notification-item', ['notif' => $notification])
                                    @endforeach
                                @else
                                    <div class="p-6 text-center text-xs text-text-tertiary">
                                        No notifications yet.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('profile') }}" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                        @if(Auth::user()->avatar_url)
                            <img src="{{ Auth::user()->avatar_url }}"
                                class="h-9 w-9 bg-surface-highlight object-cover border border-surface-highlight">
                        @else
                            <div
                                class="h-9 w-9 bg-surface-highlight flex items-center justify-center text-xs font-bold text-accent border border-surface-highlight">
                                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                            </div>
                        @endif
                        <span
                            class="hidden md:inline text-sm font-medium text-text-primary">{{ Auth::user()->display_name }}</span>
                    </a>
                @endauth
            </div>
        </header>


        <main class="flex-1 overflow-y-auto @yield('main-padding', 'p-4 md:p-8') custom-scrollbar">
            <div class="@yield('container-class', 'max-w-7xl mx-auto w-full')">
                @if (session('success'))
                    <script>document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));</script>
                @endif

                @if (session('error'))
                    <script>document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'error'));</script>
                @endif

                @if (session('warning'))
                    <script>document.addEventListener('DOMContentLoaded', () => showToast(@json(session('warning')), 'warning'));</script>
                @endif

                @if (session('info'))
                    <script>document.addEventListener('DOMContentLoaded', () => showToast(@json(session('info')), 'info'));</script>
                @endif

                @yield('content')
            </div>
        </main>

    </div>

    @auth
        <x-modal id="report-modal"
                 title="Report Content"
                 submitLabel="Submit Report"
                 variant="danger">

            <p class="text-sm text-text-secondary">
                Please describe why this content is inappropriate or low-quality.
            </p>
            <div class="mt-4">
                <textarea name="reason" id="report-reason" rows="4" required maxlength="1000"
                    class="w-full bg-zinc-950 border border-zinc-800 text-text-primary p-3 focus:border-accent focus:ring-0 transition-colors text-sm placeholder-zinc-700"
                    placeholder="Reason for reporting..."></textarea>
            </div>

        </x-modal>
    @endauth

    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" 
        class="fixed bottom-6 right-6 z-50 p-3 bg-accent hover:bg-accent-hover text-white rounded-full shadow-lg opacity-0 pointer-events-none transition-all duration-300 hover:scale-110"
        aria-label="Scroll to top">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarOverlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                const isClosed = sidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    // Open
                    sidebar.classList.remove('-translate-x-full');
                    sidebarOverlay.classList.remove('hidden');
                    // distinct timeout to allow transition
                    setTimeout(() => {
                        sidebarOverlay.classList.remove('opacity-0');
                    }, 10);
                } else {
                    // Close
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('opacity-0');
                    setTimeout(() => {
                        sidebarOverlay.classList.add('hidden');
                    }, 300);
                }
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            if (sidebarClose) {
                sidebarClose.addEventListener('click', toggleSidebar);
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }

            // Scroll to top button
            const scrollBtn = document.getElementById('scroll-to-top');
            const mainContent = document.querySelector('main');
            if (scrollBtn && mainContent) {
                mainContent.addEventListener('scroll', () => {
                    if (mainContent.scrollTop > 200) {
                        scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
                        scrollBtn.classList.add('opacity-100');
                    } else {
                        scrollBtn.classList.add('opacity-0', 'pointer-events-none');
                        scrollBtn.classList.remove('opacity-100');
                    }
                });

                scrollBtn.addEventListener('click', () => {
                    mainContent.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        });
    </script>
</body>

</html>