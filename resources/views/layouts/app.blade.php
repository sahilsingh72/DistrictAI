<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dashboard') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('assets/images/DistrictAI.png') }}">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script rel="stylesheet" src="{{ asset('css/tailwind.min.css') }}"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-800">
        <div x-data="{ sidebarOpen: false, collapsed: false }" class="flex min-h-screen relative bg-gray-100 h-screen overflow-hidden">

            {{-- Mobile overlay --}}
            <div
                x-show="sidebarOpen"
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/50 z-30 lg:hidden"
                x-transition
            ></div>            
            
            {{-- @include('layouts.navigation') --}}
            @include('components.sidebar')
            
            <div class="flex flex-col flex-1">
                @include('components.navbar')
                
                <main class="flex-1 overflow-y-auto bg-gray-50">
                    @yield('content')
                </main>
            </div>

            <!-- Page Heading -->
            {{-- @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main> --}}
        </div>
        <script src="//unpkg.com/alpinejs" defer></script>
    </body>
</html>
