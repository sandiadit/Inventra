<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased" style="font-family: 'Inter', sans-serif;">
    <div class="flex min-h-screen bg-white">

        <!-- Left Side / Form Side -->
        <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-8 sm:p-12 lg:p-24 relative">
            <!-- Logo Top Left (Mobile & Desktop) -->

            <!-- Form Container -->
            <div class="w-full max-w-sm mt-16 sm:mt-0">
                {{ $slot }}
            </div>
        </div>

        <!-- Right Side / Graphic Side -->
        <div class="hidden lg:flex w-1/2 relative overflow-hidden"
            style="background: linear-gradient(135deg, #4f46e5, #4338ca);">
            <!-- Abstract decorative bg patterns -->
            <div class="absolute inset-0 opacity-10"
                style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 30px 30px;">
            </div>
            <div
                class="absolute -top-32 -right-32 w-96 h-96 bg-white rounded-full mix-blend-overlay opacity-20 blur-3xl">
            </div>
            <div
                class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#6366f1] rounded-full mix-blend-overlay opacity-50 blur-3xl">
            </div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center h-full px-20">
                <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">
                    Effortlessly manage your <br /> inventory and operations.
                </h1>
                <p class="text-indigo-100 text-lg">
                    Sign in to access your comprehensive dashboard, track activities, and manage your team from
                    anywhere.
                </p>
            </div>
        </div>

    </div>
</body>

</html>