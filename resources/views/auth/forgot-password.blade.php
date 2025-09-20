@extends('layouts.app')

@section('content')
    <form action="{{ route('password.email') }}" method="POST">
    @csrf
    
    {{-- email --}}
    <div>    
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input type="email" name="email" required/>
        <x-input-error :messages="$errors->get('email')"/>
    </div>

    <x-button>Send Reset Link</x-button>
</form>
@endsection