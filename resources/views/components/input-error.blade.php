@props(['messages'])

@if($messages)
    <ul {{ $attributes->merge(['class' => 'text-red-500 text-sm'])}}>
        @foreach ($errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif