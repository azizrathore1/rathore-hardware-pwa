<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-products-body">
    <div class="admin-products-container" style="max-width: 600px;">

        <!-- Header Section -->
        <div class="admin-top-header">
            <div>
                <h1>Add New Category</h1>
                <p>Rathore Hardware &amp; Sanitary Store</p>
            </div>

            <div>
                <a href="{{ route('admin.categories.index') }}" class="admin-btn admin-btn-secondary">
                    <span>← Back to Categories</span>
                </a>
            </div>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                <ul style="margin: 0; padding-left: 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="admin-panel" style="padding: 24px;">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; font-size: 14px; color: #103828; margin-bottom: 6px;">Category Name *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="e.g. Sanitary Fittings, PVC Pipes"
                        style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; outline: none;"
                    >
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; font-size: 14px; color: #103828; margin-bottom: 6px;">Description</label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Brief summary of items in this category..."
                        style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; outline: none;"
                    >{{ old('description') }}</textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; font-size: 14px; color: #103828; margin-bottom: 6px;">Sort Order</label>
                    <input
                        type="number"
                        name="sort_order"
                        value="{{ old('sort_order', 0) }}"
                        style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; outline: none;"
                    >
                    <span style="font-size: 12px; color: #68746b; margin-top: 4px; display: block;">Lower numbers appear first on the storefront.</span>
                </div>

                <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        style="width: 16px; height: 16px; accent-color: #174c38;"
                    >
                    <label for="is_active" style="font-weight: 600; font-size: 14px; color: #103828; cursor: pointer;">Active on Storefront</label>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.categories.index') }}" class="admin-btn admin-btn-secondary" style="text-decoration: none; line-height: normal;">Cancel</a>
                    <button type="submit" class="admin-btn admin-btn-primary">Save Category</button>
                </div>
            </form>
        </div>

    </div>
</body>
</html>
