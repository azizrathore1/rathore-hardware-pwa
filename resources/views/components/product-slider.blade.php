{{-- resources/views/components/product-slider.blade.php --}}
@props(['images' => []])

<div class="product-gallery">
    <!-- Main Display Image -->
    <div class="main-image-wrapper">
        <img id="mainSinkImage"
             src="{{ asset($images[0]['full'] ?? 'products/single-bowl-handmade-sink-golden.webp') }}"
             alt="{{ $images[0]['alt'] ?? 'Kitchen Sink' }}">

        <!-- Navigation Arrows -->
        <button class="slider-btn prev-btn" type="button" onclick="changeSlide(-1)">&#10094;</button>
        <button class="slider-btn next-btn" type="button" onclick="changeSlide(1)">&#10095;</button>
    </div>

    <!-- Thumbnail Strip -->
    <div class="thumbnail-strip">
        @foreach($images as $index => $image)
            <img class="thumb-item {{ $loop->first ? 'active' : '' }}"
                 src="{{ asset($image['thumb']) }}"
                 alt="{{ $image['alt'] }}"
                 data-full="{{ asset($image['full']) }}"
                 onclick="selectSlide({{ $index }})">
        @endforeach
    </div>
