<nav class="bg-black text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-2xl font-bold">
            Furniture Shop
        </a>

        {{-- Menu --}}
        <ul class="flex gap-6">

            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-yellow-400' : 'hover:text-yellow-300' }}">
                    Home
                </a>
            </li>

            <li>
                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'text-yellow-400' : 'hover:text-yellow-300' }}">
                    About
                </a>
            </li>

            <li>
                <a href="{{ route('contact') }}"
                   class="{{ request()->routeIs('contact') ? 'text-yellow-400' : 'hover:text-yellow-300' }}">
                    Contact
                </a>
            </li>

        </ul>
    </div>
</nav>
