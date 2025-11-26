<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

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

<body class="text-gray-900 bg-gray-50">
    <main class="container mx-auto px-4 mt-10 max-w-7xl">
        <header class="bg-white border rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold text-blue-600">
                    <a href="{{ route('feed') }}">PingPong Q&A</a>
                </h1>

                @auth
                    <div class="flex items-center gap-4">
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                                class="bg-purple-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-purple-700 transition-colors shadow-sm">
                                Admin Panel
                            </a>
                        @endif

                        @if(Auth::user()->isModerator())
                            <a href="{{ route('moderator.reports.index') }}"
                                class="bg-orange-500 text-white px-4 py-2 rounded text-sm font-medium hover:bg-orange-600 transition-colors shadow-sm">
                                Moderation
                            </a>
                        @endif

                        <a href="{{ route('tags.index') }}"
                            class="text-gray-700 px-4 py-2 rounded text-sm font-medium hover:bg-gray-100 transition-colors border border-gray-300">
                            Browse Tags
                        </a>

                        <a href="{{ route('questions.create') }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700 transition-colors">
                            Ask Question
                        </a>

                        <a href="{{ route('profile') }}" class="font-medium text-blue-600 hover:underline">
                            {{ Auth::user()->username }}
                        </a>

                        <span class="text-xs px-2 py-1 rounded-full
                                        @if(Auth::user()->role === 'Admin') bg-red-100 text-red-800
                                        @elseif(Auth::user()->role === 'Moderator') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800
                                        @endif">
                            {{ Auth::user()->role }}
                        </span>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>

            @auth
                <!-- Search Bar -->
                <form action="{{ route('search') }}" method="GET" class="w-full">
                    <div
                        class="flex w-full border border-gray-300 rounded-lg bg-white overflow-hidden focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                        <input type="text" name="q" placeholder="Search questions and answers..."
                            class="flex-grow px-4 py-2 border-none focus:ring-0 text-gray-900 placeholder-gray-500 h-10"
                            minlength="2">

                        <select name="match"
                            class="bg-gray-50 border-none text-gray-600 text-sm font-medium px-3 py-2 cursor-pointer focus:ring-0 hover:bg-gray-100 h-10">
                            <option value="full" {{ request('match') === 'full' ? 'selected' : '' }}>Smart</option>
                            <option value="exact" {{ request('match') === 'exact' ? 'selected' : '' }}>Exact</option>
                        </select>

                        <button type="submit"
                            class="-ml-px px-4 py-2 border border-gray-300 rounded-r-lg bg-gray-50 text-gray-400 hover:text-blue-600 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 focus:z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </form>
            @endauth
        </header>

        <section id="content" class="bg-white border rounded-lg shadow-sm p-6">
            @yield('content')
        </section>
    </main>
</body>

</html>