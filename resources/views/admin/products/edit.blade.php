<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
    <main class="container admin-container">
        <header class="header">
            <div>
                <h1>Edit Product</h1>
                <p>Rathore Hardware &amp; Sanitary Store</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="button secondary">
                Back to Products
            </a>
        </header>

        <section class="panel">
            <h2>Product Details: {{ $product->name }}</h2>
            <p class="help">
                Public product prices will be displayed as “Price on request”.
                Do not enter purchase costs or profit margins here.
            </p>

            @if ($errors->any())
                <div class="errors">
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Product Name *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            required
                            maxlength="255"
                            placeholder="e.g. PVC Pipe 25mm"
                        >
                    </div>

                    <div class="field">
                        <label for="brand">Brand</label>
                        <input
                            type="text"
                            id="brand"
                            name="brand"
                            list="brand-suggestions"
                            value="{{ old('brand', $product->brand) }}"
                            maxlength="255"
                            placeholder="Select or type brand (e.g. PLASCO)"
                        >
                        <datalist id="brand-suggestions">
                            <option value="PLASCO">
                            <option value="ACCUFIT">
                            <option value="NAWAB">
                            <option value="BURJ">
                            <option value="JAMIL">
                            <option value="Master Rolex">
                        </datalist>
                    </div>

                    <div class="field">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="unit">Selling Unit</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', $product->unit) }}"
                            maxlength="50"
                            placeholder="e.g. Piece, Foot, Set"
                        >
                    </div>

                    <div class="field">
                        <label for="price">Reference Price (Optional - PKR)</label>
                        <input
                            type="number"
                            step="0.01"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            placeholder="e.g. 1850 (Hidden on public store)"
                        >
                    </div>

                    <div class="field">
                        <label for="image">Product Image</label>

                        @if ($product->image_path)
                            <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 12px;">
                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;"
                                >
                                <span style="font-size: 13px; color: #64748b;">Current product image. Upload a new one to replace it.</span>
                            </div>
                        @endif

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small class="help">JPG, PNG or WebP. Maximum size: 2 MB.</small>
                    </div>

                    <div class="field full-width">
                        <label for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            maxlength="5000"
                            placeholder="Add product details, size, material or specifications..."
                        >{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="field full-width">
                        <label class="checkbox-row">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', $product->is_active) == '1' || old('is_active', $product->is_active) === true)
                            >
                            Active — show this product on the public website
                        </label>

                        <label class="checkbox-row">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked(old('is_featured', $product->is_featured) == '1' || old('is_featured', $product->is_featured) === true)
                            >
                            Featured product — highlight it on the homepage
                        </label>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="button primary">
                        Update Product
                    </button>

                    <a href="{{ route('admin.products.index') }}" class="button secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
