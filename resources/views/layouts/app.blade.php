<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16 items-center">

                    <div class="flex items-center gap-6">
                        <a href="{{ route('dashboard') }}" class="text-lg font-bold text-indigo-600">
                            Kitchen System
                        </a>

                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-indigo-600">
                            Dashboard
                        </a>

                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('stock-ins.index') }}" class="text-sm text-gray-700 hover:text-indigo-600">Stock In</a>
                                <a href="{{ route('stock-outs.index') }}" class="text-sm text-gray-700 hover:text-indigo-600">Stock Out</a>
                                <a href="{{ route('center-distributions.index') }}" class="text-sm text-gray-700 hover:text-indigo-600">Centers</a>
                            @endif

                            <a href="{{ route('reports.daily') }}" class="text-sm text-gray-700 hover:text-indigo-600">
                                Reports
                            </a>
                        @endauth
                    </div>

                    @auth
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">
                                {{ auth()->user()->name }}
                            </span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 hover:underline">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endauth

                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    </body>
</html>