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
        <form action="{{ route('verification.send') }}" method="POST" @class(['w-full max-w-md bg-white rounded-lg shadow-md p-6 space-y-4'])>
            @csrf
            
            <x-button>Resend Verification Email</x-button>
        </form>
    </div>
</body>
</html>