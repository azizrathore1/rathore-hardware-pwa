<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} - Rathore Hardware & Sanitary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">

    <style>
        body { background-color: #f8fafc; font-family: system-ui, -apple-system, sans-serif; color: #1e293b; }
        .store-header { background: #174c38; color: #ffffff; padding: 20px 0; margin-bottom: 30px; }
        .product-card { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: #ffffff; transition: transform 0.2s, box-shadow 0.2s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .product-img-box { width: 100%; height: 210px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
        .product-img-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease-in-out; }
        .product-card:hover .product-img-box img { transform: scale(1.08); }
        .whatsapp-btn { background-color: #25d366; color: #ffffff; font-weight: 600; border: none; border-radius: 8px; padding: 10px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .whatsapp-btn:hover { background-color: #20ba5a; color: #ffffff; }
    </style>
</head>
<body>

    <header class="store-header shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="text-white text-decoration-none h4 fw-bold mb-0">Rathore Hardware & Sanitary</a>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">← Back to Storefront</a>
        </div>
    </header>

    <div class="container pb-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-success">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
            </ol>
        </nav>

        @php
            $isGeyserCategory = in_array($category->slug, ['water-geyser', 'water-heaters-geysers'], true);
            $isTankCategory = ($category->slug === 'water-tanks');
            $isFastenersCategory = ($category->slug === 'fasteners');
        @endphp

        <!-- Dynamic Category Header Section -->
        <div class="bg-white p-4 rounded-3 border mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">{{ $category->name }}</h2>
                <p class="text-muted mb-0 small">
                    {{ $category->description ?? 'Explore premium quality ' . strtolower($category->name) . ' items available at Rathore Hardware & Sanitary Store in Kunjah.' }}
                </p>
            </div>
            <span class="badge bg-success fs-6 px-3 py-2">
                @if($isGeyserCategory)
                    4 Series Available
                @elseif($isTankCategory)
                    5 Series Available
                @else
                    {{ $products->count() }} Products Available
                @endif
            </span>
        </div>
        <!-- Subcategories Pill Bar -->
        @if($subcategories->isNotEmpty() && !$isGeyserCategory && !$isTankCategory)
            <div class="mb-4">
                <h6 class="fw-bold mb-2 text-uppercase text-muted small">Explore {{ $category->name }} Subcategories</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($subcategories as $sub)
                        <a href="{{ route('category.show', $sub->slug) }}" class="btn btn-sm btn-white border shadow-sm">
                            {{ $sub->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Fasteners "Shop by Type" Interactive Grid -->
        @if($isFastenersCategory)
            <div class="mb-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-success">Shop Fasteners by Type</h4>
                    <p class="text-muted small">
                        Explore our range of bolts, screws, nails, anchors and other fastening accessories.
                    </p>
                </div>

                @php
                    $fastenerTypes = [
                        [
                            'name' => 'Bolts, Nuts & Washers',
                            'slug' => 'bolts-nuts-washers',
                            'image' => asset('storage/products/bolts-nuts-washers.jpg'),
                        ],
                        [
                            'name' => 'Screws',
                            'slug' => 'screws',
                            'image' => asset('storage/products/screws.jpg'),
                        ],
                        [
                            'name' => 'Nails',
                            'slug' => 'nails',
                            'image' => asset('storage/products/nails.jpg'),
                        ],
                        [
                            'name' => 'Wall Plugs & Anchors',
                            'slug' => 'wall-plugs-anchors',
                            'image' => asset('storage/products/wall-plugs-anchors.jpg'),
                        ],
                        [
                            'name' => 'Threaded Rods',
                            'slug' => 'threaded-rods',
                            'image' => asset('storage/products/threaded-rods.jpg'),
                        ],
                        [
                            'name' => 'Hooks & U-Bolts',
                            'slug' => 'hooks-u-bolts',
                            'image' => asset('storage/products/hooks-u-bolts.jpg'),
                        ],
                    ];
                @endphp

                <div class="row g-4 justify-content-center">
                    @foreach($fastenerTypes as $type)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <a href="{{ route('category.show', $type['slug']) }}"
                               class="text-decoration-none">
                                <div class="product-card h-100 p-3 text-center border shadow-sm">
                                    <div class="product-img-box rounded mb-3 bg-light">
                                        <img src="{{ $type['image'] }}"
                                             alt="{{ $type['name'] }}"
                                             loading="lazy"
                                             onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                                    </div>

                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">
                                        {{ $type['name'] }}
                                    </h6>

                                    <p class="text-success small mb-0"
                                       style="font-size: 11px; font-weight: 600;">
                                        Explore Category &rarr;
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Water Geysers "Shop by Type" Interactive Grid -->
        @if($isGeyserCategory)
            <div class="mb-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-success">Shop Water Geysers by Type</h4>
                    <p class="text-muted small">Select a geyser type below to view models, capacity variants, technical specs, and WhatsApp pricing.</p>
                </div>

                @php
                    $geyserTypes = [
                        [
                            'name'  => 'Instant Gas Water Heater Geyser',
                            'slug'  => 'instant-gas-water-heater-geyser',
                            'image' => asset('storage/products/instant-gas-geyser.webp'),
                            'badge' => 'Instant Heating'
                        ],
                        [
                            'name'  => 'Electric Water Heater Geyser',
                            'slug'  => 'electric-water-heater-geyser',
                            'image' => asset('storage/products/electric-water-geyser.webp'),
                            'badge' => 'Electric Storage'
                        ],
                        [
                            'name'  => 'Gas Geyser',
                            'slug'  => 'gas-geyser',
                            'image' => asset('storage/products/gas-geyser.webp'),
                            'badge' => 'Gas Storage'
                        ],
                        [
                            'name'  => 'Eco Power Watt Control & Solar Water Heaters',
                            'slug'  => 'eco-power-watt-control-solar-water-heaters',
                            'image' => asset('storage/products/solar-water-heater.webp'),
                            'badge' => 'Solar Hybrid'
                        ],
                    ];
                @endphp

                <div class="row g-4 justify-content-center">
                    @foreach($geyserTypes as $type)
                        <div class="col-12 col-sm-6 col-md-3">
                            <a href="{{ route('category.show', $type['slug']) }}" class="text-decoration-none">
                                <div class="product-card h-100 p-3 text-center border shadow-sm">
                                    <div class="product-img-box rounded mb-3 bg-light">
                                        <img src="{{ $type['image'] }}" alt="{{ $type['name'] }}" loading="lazy" onerror="this.onerror=null; this.src='https://via.placeholder.com/300x210?text=Water+Geyser';">
                                    </div>
                                    <span class="badge bg-success mb-2">{{ $type['badge'] }}</span>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">{{ $type['name'] }}</h6>
                                    <p class="text-success small mb-0" style="font-size: 11px; font-weight: 600;">Click to view capacity matrix &rarr;</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Water Tanks "Shop by Type" Interactive Grid -->
        @if($isTankCategory)
            <div class="mb-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-success">Shop Water Storage Tanks & Accessories</h4>
                    <p class="text-muted small">Select a tank category below to view brand specifications, capacities, and direct WhatsApp quotes.</p>
                </div>

                @php
                    $tankTypes = [
                        [
                            'name'  => 'Overhead Plastic Tanks',
                            'slug'  => 'overhead-plastic-tanks',
                            'image' => asset('storage/products/overhead-plastic-tank-1000l.jpg'),
                            'badge' => 'Multi-Brand Plastic',
                            'desc'  => 'Dura, Turk Plast, Prime Master & Popular'
                        ],
                        [
                            'name'  => 'Underground Water Tanks',
                            'slug'  => 'underground-water-tanks',
                            'image' => asset('storage/products/underground-water-tank-2000l.png'),
                            'badge' => 'Heavy Duty',
                            'desc'  => 'High-capacity underground storage solutions'
                        ],
                        [
                            'name'  => 'Fiberglass Tanks',
                            'slug'  => 'fiberglass-tanks',
                            'image' => asset('storage/products/fiberglass-tank-5000l.jfif'),
                            'badge' => 'Industrial Grade',
                            'desc'  => 'Corrosion-resistant industrial tanks'
                        ],
                        [
                            'name'  => 'Tank Adapters & Outlets',
                            'slug'  => 'tank-adapters-outlets',
                            'image' => asset('storage/products/tank-adapter-outlet.jpg'),
                            'badge' => 'Brass Fittings',
                            'desc'  => 'Heavy brass connectors and tank outlets'
                        ],
                        [
                            'name'  => 'Automatic Level Controllers',
                            'slug'  => 'automatic-level-controllers',
                            'image' => asset('storage/products/automatic-level-controller.jfif'),
                            'badge' => 'Auto Switch',
                            'desc'  => 'Float switches and water level controllers'
                        ],
                    ];
                @endphp

                <div class="row g-4 justify-content-center">
                    @foreach($tankTypes as $type)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <a href="{{ route('category.show', $type['slug']) }}" class="text-decoration-none">
                                <div class="product-card h-100 p-3 text-center border shadow-sm">
                                    <div class="product-img-box rounded mb-3 bg-light">
                                        <img src="{{ $type['image'] }}" alt="{{ $type['name'] }}" loading="lazy" onerror="this.onerror=null; this.src='https://via.placeholder.com/300x210?text=Water+Tank';">
                                    </div>
                                    <span class="badge bg-success mb-2">{{ $type['badge'] }}</span>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">{{ $type['name'] }}</h6>
                                    <p class="text-muted small mb-2" style="font-size: 11px;">{{ $type['desc'] }}</p>
                                    <p class="text-success small mb-0" style="font-size: 11px; font-weight: 600;">View Brands & Slider &rarr;</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif


        <!-- Standard Database Product Grid (Only renders for normal database categories) -->
        @if(!$isGeyserCategory && !$isTankCategory)
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="product-card h-100 d-flex flex-column">
                            <a href="{{ route('product.show', $product->slug) }}"
                               class="text-decoration-none">
                                <div class="product-img-box">
                                    <img src="{{ \App\Support\ProductImage::resolve($product->image_path) }}"
                                         alt="{{ $product->name }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                                </div>
                            </a>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h6 class="fw-bold text-dark mb-2">
                                    <a href="{{ route('product.show', $product->slug) }}"
                                       class="text-dark text-decoration-none">
                                        {{ $product->name }}
                                    </a>
                                </h6>

                                <p class="text-muted small mb-3 flex-grow-1">
                                    {{ Str::limit($product->description, 70) }}
                                </p>

                                <a href="https://wa.me/923338401850?text={{ urlencode('Inquiry about ' . $product->name) }}"
                                   target="_blank"
                                   class="whatsapp-btn">
                                    💬 Ask for Price Quote
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    @if($subcategories->isEmpty())
                        <div class="col-12 text-center py-5">
                            <div class="p-5 bg-white rounded-3 border">
                                <span style="font-size: 48px;">📦</span>
                                <h5 class="fw-bold mt-3">No Products Found</h5>
                                <p class="text-muted small">
                                    No items currently seeded under {{ $category->name }}.
                                </p>
                                <a href="{{ url('/') }}" class="btn btn-success btn-sm mt-2">
                                    Return to Storefront
                                </a>
                            </div>
                        </div>
                    @endif
                @endforelse
            </div>
        @endif

    <script src="{{ asset('js/slider.js') }}" defer></script>
</body>
</html>
