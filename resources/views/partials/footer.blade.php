<footer class="bg-gray-900 text-white mt-10">
    <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">

        {{-- Brand --}}
        <div>
            <h2 class="text-2xl font-bold mb-4">
                Furniture Shop
            </h2>

            <p class="text-gray-400">
                Modern furniture collections for your home and office.
            </p>
        </div>

        {{-- Quick Links --}}
        <div>
            <h3 class="text-lg font-semibold mb-4">
                Quick Links
            </h3>

            <ul class="space-y-2 text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h3 class="text-lg font-semibold mb-4">
                Contact
            </h3>

            <p class="text-gray-400">
                Dhaka, Bangladesh
            </p>

            <p class="text-gray-400">
                info@furnitureshop.com
            </p>
        </div>
    </div>

    <div class="border-t border-gray-700 py-4 text-center text-gray-500">
        © {{ date('Y') }} Furniture Shop. All rights reserved.
    </div>
</footer>
