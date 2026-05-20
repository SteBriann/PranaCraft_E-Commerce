<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'PranaCraft' }}</title>
        @livewireStyles
        @vite(['resources/css/app.css'])  {{-- CSS only di head --}}
    </head>
    <body class="bg-slate-200 dark:bg-slate-700">
        @livewire('partials.navbar')
        <main>
            {{ $slot }}
        </main>
        @livewire('partials.footer')

        @livewireScripts
        @vite(['resources/js/app.js'])  {{-- JS pindah ke sini, SETELAH livewireScripts --}}


    </body>
</html>