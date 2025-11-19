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
    <body>
        <main>
            <header>
                <h1><a href="{{ route('feed') }}">PingPong Q&A</a></h1>

                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                    <span>{{ Auth::user()->username }}</span>
                @endauth
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>