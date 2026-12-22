@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Category Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900" style="color: #174c38;">
            {{ $category->name ?? 'Single Bowl Hand Made Kitchen Sink' }}
        </h1>
        <p class="text-sm text-gray-600 mt-1">
            Explore our collection of single bowl hand made kitchen sink products.
        </p>
    </div>

    <!-- Flexible Slug & Route Matching for Kitchen Sink Gallery -->
    @php
        $currentSlug = $category->slug ?? '';
        $isSinkCategory = Str::contains($currentSlug, 'single-bowl') || request()->is('*single-bowl*');
    @endphp

    @if($isSinkCategory)
        <section class="mb-8 p-6 bg-white rounded-xl border border-gray-200 shadow-sm">
            @php
                $sinkImages = [
                    [
                        'thumb' => asset('products/single-bowl-handmade-sink-golden.webp'),
                        'full'  => asset('products/single-bowl-handmade-sink-golden.webp'),
                        'alt'   => '60x45 Golden Kitchen Sink Main View'
                    ],
                    [
                        'thumb' => asset('products/single-bowl-handmade-sink-golden-2.webp'),
                        'full'  => asset('products/single-bowl-handmade-sink-golden-2.webp'),
                        'alt'   => 'Golden Sink Accessories & Strainer'
                    ],
                    [
                        'thumb' => asset('products/single-bowl-handmade-sink-golden-3.webp'),
                        'full'  => asset('products/single-bowl-handmade-sink-golden-3.webp'),
                        'alt'   => 'Golden Sink Bowl Depth'
                    ],
                ];
            @endphp

            <!-- Slider Component -->
            <x-product-slider :images="$sinkImages" />

            <!-- Direct WhatsApp Order Button -->
            <div style="text-align: center; margin-top: 20px;">
                <a href="https://wa.me/923338401850?text={{ urlencode('Assalam-o-Alaikum Rathore Hardware! I would like to inquire about the price of 60 x 45 Golden Kitchen Sink Handmade.') }}"
                   target="_blank"
                   style="background: #25D366; color: white; padding: 10px 22px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                    Inquire Price on WhatsApp 💬
                </a>
            </div>
        </section>
    @endif

    <!-- Standard Product Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @if(isset($products) && count($products) > 0)
            @foreach($products as $product)
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-semibold text-lg text-gray-900">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $product->brand }} &middot; {{ $product->unit }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ $product->description }}</p>
                </div>
            @endforeach
        @endif
    </div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/slider.js') }}" defer></script>
@endpush
