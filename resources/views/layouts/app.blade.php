<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-white">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow">
                    <div class="text-2xl font-bold my-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            

            <!-- Page Content -->
            <main class = "max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8" >
                <div class = "flex items-center gap-4 mb-4">
                <a href='{{url()->previous()}}' class="inline-block bg-blue-500 text-white px-4 py-4 rounded">
    Go Back
</a>
@yield('next_to_button')
</div>
                <div>
                    <h1 class="text-2xl font-bold mb-4">@yield('header')</h1></div>

                    @if ($errors->any())
    <div>
        Errors:
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<h1><livewire:notification-output/></h1>

                @yield('content')
            </main>
        </div>
    </body>
</html>
