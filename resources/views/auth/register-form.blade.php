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
        <form action="{{ route('register') }}" method="POST" @class(['w-full max-w-md bg-white rounded-lg shadow-md p-6 space-y-4'])>
            @csrf

            {{-- Name --}}
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input type="text" id="name" name="name" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" />
            </div>
            
            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input type="text" id="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input type="password" id="password"  name="password" required />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password_confirmation" :value="__('Password Confirm')" />
                <x-text-input type="password" id="password_confirmation"  name="password_confirmation" required />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <x-button>Register</x-button>

            {{-- Options --}}
            <div class="mb-3 flex items-center justify-between">
                <a href="{{ route('password.request') }}">Forgot Password?</a>
                <a href="{{ route('login-form') }}" class="text-sm text-indigo-600 hover:underline">Login</a>
            </div>

        </form>
    </div>
</body>
</html>