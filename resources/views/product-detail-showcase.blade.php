<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item['title'] }} - Rathore Hardware & Sanitary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
    <style>
        body { background-color: #f8fafc; font-family: system-ui, -apple-system, sans-serif; color: #1e293b; }
        .store-header { background: #174c38; color: #ffffff; padding: 20px 0; margin-bottom: 30px; }
        .whatsapp-btn { background-color: #25d366; color: #ffffff; font-weight: 600; border: none; border-radius: 8px; padding: 12px 24px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
        .whatsapp-btn:hover { background-color: #20ba5a; color: #ffffff; }
        .spec-list dt { font-weight: 600; color: #475569; }
        .spec-list dd { color: #1e293b; margin-bottom: 0.5rem; }
    </style>
</head>
<body>

    <header class="store-header shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="text-white text-decoration-none h4 fw-bold mb-0">
                Rathore Hardware & Sanitary
            </a>

            <a href="{{ $item['category_url'] ?? url('/') }}"
               class="btn btn-outline-light btn-sm">
                ← Back to Category
            </a>
        </div>
    </header>

    <div class="container pb-5">
        <div class="card shadow-sm border-0 p-4 bg-white rounded-3 mx-auto" style="max-width: 850px;">
            <div class="text-center mb-4">
                <span class="badge bg-success mb-2 px-3 py-2 fs-6">{{ $item['badge'] ?? 'Featured Product' }}</span>
                <h3 class="fw-bold text-dark mb-2">{{ $item['title'] }}</h3>

                @if(!empty($item['description']))
                    <p class="text-muted text-center px-md-4 small mb-3">{{ $item['description'] }}</p>
                @else
                    <p class="text-muted small">Click thumbnails below to switch angles and inspect specifications.</p>
                @endif
            </div>

            <!-- Custom Slider Blade Component -->
            <x-product-slider :images="$item['images']" />

            <!-- Product Specifications Section (if available) -->
            @if(!empty($item['specs']))
                <div class="mt-4 p-3 bg-light rounded border">
                    <h6 class="fw-bold text-success mb-3 text-uppercase" style="font-size: 13px;">Technical Specifications</h6>
                    <dl class="row spec-list small mb-0">
                        @foreach($item['specs'] as $key => $val)
                            <dt class="col-sm-4">{{ $key }}</dt>
                            <dd class="col-sm-8">{{ $val }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endif
             <!-- Water Tank Dimensions Table (if available) -->
            @if(!empty($item['dimensions']))
                <div class="mt-4 p-4 bg-light rounded border">
                    <h5 class="fw-bold text-success mb-3" style="font-size: 16px;">
                        Accufit Water Tank Dimensions
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle bg-white rounded overflow-hidden shadow-sm mb-0" style="font-size: 14px;">
                            <thead class="table-dark">
                                <tr>
                                    <th>Capacity</th>
                                    <th>Height (mm)</th>
                                    <th>Diameter (mm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item['dimensions'] as $dimension)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $dimension['capacity'] }}</td>
                                        <td>{{ $dimension['height'] }}</td>
                                        <td>{{ $dimension['diameter'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
            <!-- Variant Capacity / Size Selector Table (if available for Water Tanks, etc.) -->
            @if(!empty($item['variants']))
                <div class="mt-4 p-4 bg-light rounded border">
                    <h5 class="fw-bold text-success mb-3" style="font-size: 16px;">Available Capacities & Sizes</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle bg-white rounded overflow-hidden shadow-sm mb-0" style="font-size: 14px;">
                            <thead class="table-dark">
                                <tr>
                                    <th>Capacity / Size</th>
                                    <th>Dimensions</th>
                                    <th>Price Quote</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item['variants'] as $variant)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $variant['capacity'] }}</td>
                                        <td><span class="badge bg-secondary">{{ $variant['dimensions'] }}</span></td>
                                        <td class="text-success fw-semibold">{{ $variant['price'] }}</td>
                                        <td class="text-end">
                                            <a href="https://wa.me/923338401850?text={{ urlencode('Assalam-o-Alaikum Rathore Hardware! I am interested in inquiring about: ' . $item['title'] . ' (' . $variant['capacity'] . ')') }}"
                                               target="_blank"
                                               class="btn btn-sm btn-success fw-bold px-3">
                                               💬 Inquire
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- General WhatsApp Inquiry Button -->
            <div class="text-center mt-4">
                <a href="https://wa.me/923338401850?text={{ urlencode($item['whatsapp_msg']) }}"
                   target="_blank"
                   class="whatsapp-btn">
                    💬 Inquire Price on WhatsApp
                </a>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/slider.js') }}" defer></script>
</body>
</html>
