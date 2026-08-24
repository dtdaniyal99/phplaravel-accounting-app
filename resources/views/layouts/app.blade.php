<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <!-- x-data parent level par rakha gaya hai taa ke navigation aur sidebar dono access kar sakein -->
        <div class="min-h-screen" x-data="{ sidebarOpen: false }">
            
            <!-- Sidebar Area -->
            @include('layouts.sidebar')

            <!-- Main Content Area (md:pl-16 for mini sidebar, lg:pl-64 for full sidebar) -->
            <div class="flex flex-col md:pl-16 lg:pl-64">
                
                <!-- Top Navigation -->
                @include('layouts.navigation')

                <!-- Page Heading -->
                @if (isset($header))
                    <header class="bg-white shadow-sm">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="flex-1 py-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>