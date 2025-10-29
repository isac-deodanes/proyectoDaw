<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <style>
            .button-danger {
                display: inline-flex; 
                align-items: center;
                gap: 0.5rem; 
                background-color: #dc2626;
                color: white;
                padding: 0.6rem 1rem;
                border: none;
                border-radius: 6px;
                font-weight: 600; 
                font-size: 0.875rem;
                cursor: pointer;
                transition: background-color 0.3s ease, transform 0.2s ease;
            }

            .button-danger:hover {
                background-color: #b91c1c; 
                transform: translateY(-1px); 
            }

            @media (max-width: 480px) {
                .button-danger span {
                    display: none;
                }
                .button-danger {
                    padding: 0.6rem 0.8rem; 
                }
            }
        </style>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-200 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
