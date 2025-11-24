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
    <main class="container mx-auto px-4 mt-10 max-w-5xl">
        <header class="bg-white border rounded-lg shadow-sm p-6 flex justify-between items-center mb-6">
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
                    <a href="{{ route('questions.create') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700 transition-colors">
                        Ask Question
                    </a>
                    <a href="{{ route('profile') }}" class="font-medium text-blue-600 hover:underline">
                        {{ Auth::user()->username }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                    </form>
                </div>
            @endauth
        </header>

        <section id="content" class="bg-white border rounded-lg shadow-sm p-6 mb-10">
            @yield('content')
        </section>
    </main>
</body>

</html>