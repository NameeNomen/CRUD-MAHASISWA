<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <style>
            .flex{
                text-transform:capitalize;
                font-family:'garamond';
                letter-spacing:2;
                font-size:15;
               

            }
        </style>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased antialiased bg-gray-100">
        <div class="min-h-screen">
            
            @include('layouts.navigation')
        <div class="flex">
            <aside class="w-64 bg-pink border-r shadow-sm min-h-screen">
                <nav class="p-4 space-y-1">
                    <a href="{{ route('dashboard') }}"
                    class="block px-4 py-2 rounded hover:bg-gray-200{{request()->routeIs('dashboard') ? 'bg-gray-200 font-semibold' : ''}}">
                    dashboard
                    </a>
                    <a href="{{route('mahasiswa.index') }} "class="block px-4 py-2 rounded hover:bg-gray-200{{request()->routeIs('mahasiswa*') ? 'bg-gray-200 font-semibold' : ''}}">
                        mahasiswa
                    </a> 
                     <a href="{{route('matakuliah.index') }} "class="block px-4 py-2 rounded hover:bg-gray-200{{request()->routeIs('matakuliah*') ? 'bg-gray-200 font-semibold' : ''}}">
                        matakuliah
                    </a> 
                </nav>
            </aside>

            <main class="flex-1 p-6">
                {{$slot ?? ''}}
                @yield('content')
            </main>
        </div>
        </div>
    </body>
</html>
