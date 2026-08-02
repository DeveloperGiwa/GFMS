<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GFMS - Geewa Factory Management System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-blue-200">

<div class="min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/geewa-logo.png') }}"
                 class="mx-auto w-36 h-36 object-contain"
                 alt="Geewa Logo">

            <h1 class="text-3xl font-bold text-blue-900 mt-3">
                GFMS
            </h1>

            <p class="text-lg text-gray-700">
                Geewa Factory Management System
            </p>

            <p class="text-sm text-gray-500">
                Premium Table Water Production
            </p>
            <p class="text-gray-500 text-sm mt-2">
                Please sign in to continue
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            {{ $slot }}
        </div>

        <div class="text-center mt-6 text-gray-500 text-sm">
             © {{ date('Y') }} Geewa Premium Table Water
        </div>
    </div>

</div>

</body>
</html>
