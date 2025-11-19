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
    <body class="text-gray-900">
        <main class="max-w-4xl mx-auto mt-10">
            <header class="bg-white border p-6 flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-blue-600">
                    <a href="{{ route('feed') }}">PingPong Q&A</a>
                </h1>

                @auth
                    <div class="flex items-center gap-4">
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

            <section id="content" class="bg-white border p-6">
                @yield('content')
            </section>
        </main>
    </body>
</html>