@extends('layouts.app')

@section('title', $product['title'])

@section('content')

    <section class="max-w-6xl mx-auto px-6 py-16">

        <div class="grid md:grid-cols-2 gap-12 items-center">

            {{-- Product Image --}}
            <div>
                <img
                    src="{{ $product['image'] }}"
                    alt="{{ $product['title'] }}"
                    class="w-full rounded-2xl shadow-lg"
                >
            </div>

            {{-- Product Info --}}
            <div>

                <h1 class="text-5xl font-bold mb-6">
                    {{ $product['title'] }}
                </h1>

                <p class="text-gray-600 text-lg mb-6">
                    {{ $product['description'] }}
                </p>

                <p class="text-3xl font-semibold mb-8">
                    {{ $product['price'] }}
                </p>

                <button class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600">
                    Add to Cart
                </button>

            </div>

        </div>

    </section>

@endsection
