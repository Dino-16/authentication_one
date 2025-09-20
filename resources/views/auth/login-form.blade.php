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
        <form action="{{ route('login') }}" method="POST" @class(['w-full max-w-md bg-white rounded-lg shadow-md p-6 space-y-4'])>
            @csrf

            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input type="text" id="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input type="password" id="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <x-button>Login</x-button>

            {{-- Options --}}
            <div class="mb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <x-input-label for="remember" :value="__('Remember Me')" />
                </div>
                <a href="{{ route('register-form') }}" class="text-sm text-indigo-600 hover:underline">Register</a>
            </div>

        </form>
    </div>
</body>
</html>