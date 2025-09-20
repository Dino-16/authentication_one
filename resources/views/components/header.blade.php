<header @class('bg-gray-700')>
    <nav {{ $attributes->merge(['class' => 'mx-auto flex max-w-7xl items center justify-between p-6 lg:px-8']) }}>
        <h1>{{ $slot }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
        </form>
    </nav>
</header>