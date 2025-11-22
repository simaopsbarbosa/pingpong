<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Scripts -->
    @stack('scripts')
</head>

<body class="text-gray-900 bg-gray-50">
    <main class="container mx-auto px-4 mt-10 max-w-7xl">
        <header class="bg-white border rounded-lg shadow-sm p-6 flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-600">
                <a href="{{ route('feed') }}">PingPong Q&A</a>
            </h1>

            @auth
                <div class="flex items-center gap-4">
                    <a href="{{ route('questions.create') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700 transition-colors">
                        Ask Question
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:underline font-medium">
                            Admin Panel
                        </a>
                    @endif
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
        </header>

        <section id="content" class="bg-white border rounded-lg shadow-sm p-6">
            @yield('content')
        </section>
    </main>
</body>

</html>