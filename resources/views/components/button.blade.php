<button type="submit" {{ $attributes->merge(['class'=> 'w-full bg-indigo-600 text-white- py-2 px-4 rounded-md hover:bg-indigo-700 transition duration-200']) }}>
    {{ $slot }}
</button>