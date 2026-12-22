
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Rathore Hardware & Sanitary Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }

        .store-header {
            background: #174c38;
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }

        .product-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            transition: transform .2s, box-shadow .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,.08);
        }

        .product-img-box {
            width: 100%;
            height: 210px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .whatsapp-btn {
            background: #25d366;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .whatsapp-btn:hover {
            background: #20ba5a;
            color: white;
        }
    </style>
</head>

<body>

<header class="store-header shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ url('/') }}" class="text-white text-decoration-none h4 fw-bold mb-0">
            Rathore Hardware & Sanitary
        </a>

        <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">
            &larr; Back to Home
        </a>
    </div>
</header>

<div class="container pb-5">

    <div class="mb-4">
        <h2 class="fw-bold">Our Complete Product Catalogue</h2>
        <p class="text-muted">
            Explore our hardware, plumbing and sanitary products.
            Contact us for current prices and availability.
        </p>
        <span class="badge bg-success fs-6">
            {{ $products->total() }} Products Available
        </span>
    </div>

    <div class="row g-4">

        @forelse($products as $product)

            <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                <div class="product-card h-100 d-flex flex-column">

                    <a href="{{ route('product.show', $product->slug) }}"
                       class="text-decoration-none">

                        <div class="product-img-box">
                            <img
                                src="{{ \App\Support\ProductImage::resolve($product->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';"
                            >
                        </div>

                    </a>

                    <div class="p-3 d-flex flex-column flex-grow-1">

                        <h6 class="fw-bold mb-2">
                            <a href="{{ route('product.show', $product->slug) }}"
                               class="text-dark text-decoration-none">
                                {{ $product->name }}
                            </a>
                        </h6>

                        <p class="text-muted small mb-3 flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                        </p>

                        <a
                            href="https://wa.me/923338401850?text={{ urlencode('Inquiry about ' . $product->name) }}"
                            target="_blank"
                            rel="noopener"
                            class="whatsapp-btn"
                        >
                            Ask for Price Quote
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded-3 border">
                    <h5 class="fw-bold">No Products Found</h5>
                    <p class="text-muted">There are currently no active products.</p>
                    <a href="{{ url('/') }}" class="btn btn-success btn-sm">
                        Return to Storefront
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>

</div>

</body>
</html>
