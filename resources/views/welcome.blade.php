<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=noto-sans-bengali:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-black text-white min-h-screen flex flex-col items-center justify-center px-6 text-center">
        <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="w-full max-w-xl rounded-2xl">
        <h1 class="mt-8 text-3xl font-bold text-brand-400">{{ __('Hello from CowCare') }}</h1>
        <p class="mt-2 text-gray-400">{{ __('Our website is coming soon.') }}</p>
        <div class="mt-8 flex items-center gap-6">
            <x-locale-switcher class="text-gray-300" />
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-md bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold">{{ __('Log in') }}</a>
        </div>
    </body>
</html>
