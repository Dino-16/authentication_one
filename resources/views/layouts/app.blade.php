<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-screen">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Authentication One') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['h-screen m-0'])>
    <div @class(['min-h-screen flex items-center justify-center bg-gray-100 p-4'])>
        @yield('content')
    </div>
</body>
</html>