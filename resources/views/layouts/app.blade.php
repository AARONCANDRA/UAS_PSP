<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PSP StoreOps') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(245,158,11,0.10),transparent_26%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.08),transparent_22%),linear-gradient(180deg,_#f8fafc_0%,_#f8fafc_100%)]">
            @include('layouts.navigation')

            <div class="lg:pl-72">
                <div class="pt-20 lg:pt-0">
                    @isset($header)
                        <header class="border-b border-slate-200/80 bg-white/95 backdrop-blur">
                            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                                <div class="rounded-[2rem] border border-slate-200 bg-white px-5 py-5 shadow-sm shadow-slate-200/60">
                                    {{ $header }}
                                </div>
                            </div>
                        </header>
                    @endisset

                    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
