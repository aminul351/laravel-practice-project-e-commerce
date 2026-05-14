@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <section class="max-w-7xl mx-auto px-6 py-16">

        <h1 class="text-5xl font-bold mb-12 text-center">
            Our Products
        </h1>

        <div class="grid md:grid-cols-3 gap-8">

            @foreach($products as $product)

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                    {{-- Product Image --}}
                    <img
                        src="{{ $product['image'] }}"
                        alt="{{ $product['title'] }}"
                        class="w-full h-64 object-cover"
                    >

                    {{-- Product Content --}}
                    <div class="p-6">

                        <h2 class="text-2xl font-bold mb-3">
                            {{ $product['title'] }}
                        </h2>

                        <p class="text-gray-600 mb-4">
                            {{ $product['description'] }}
                        </p>

                        <p class="text-xl font-semibold mb-6">
                            {{ $product['price'] }}
                        </p>

                        {{-- Buttons --}}
                        <div class="flex gap-4">

                            <a
                                href="{{ route('product.details', $product['id']) }}"
                                class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800"
                            >
                                Details
                            </a>

                            <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Add to Cart
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

@endsection
