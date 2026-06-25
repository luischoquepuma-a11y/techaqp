<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' · ' : '' }}{{ config('app.name', 'Tech AQP') }}</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-tech-aqp.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo-tech-aqp.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased" data-preserve-scroll>
        <div class="aqp-app">
            @include('layouts.navigation')

            @isset($header)
                <header class="aqp-page-header">
                    <div class="aqp-container aqp-page-header-inner">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
