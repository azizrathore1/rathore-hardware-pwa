<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-products-body">
    <div class="admin-products-container">

        <!-- Header Section -->
        <div class="admin-top-header">
            <div>
                <h1>Manage Categories</h1>
                <p>Rathore Hardware &amp; Sanitary Store</p>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="{{ route('admin.products.index') }}" class="admin-btn admin-btn-secondary">
                    <span>← Back to Products</span>
                </a>
                <a href="{{ route('dashboard') }}" class="admin-btn admin-btn-secondary">
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Success/Error Alert Banners -->
        @if (session('success'))
            <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Main Panel -->
        <div class="admin-panel">

            <!-- Panel Header / Summary -->
            <div class="admin-panel-header">
                <div>
                    <h2>Store Categories</h2>
                    <p>Organize your products into clean storefront sections.</p>
                </div>

                <div class="admin-panel-actions">
                    <span class="admin-badge">
                        Total Categories: <strong>{{ $categories->total() }}</strong>
                    </span>

                    <a href="{{ route('admin.categories.create') }}" class="admin-btn admin-btn-primary">
                        <span>+</span>
                        <span>Add Category</span>
                    </a>
                </div>
            </div>

            <!-- Table Container -->
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Products Count</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td style="font-weight: 600; color: #103828;">
                                    {{ $category->name }}
                                </td>
                                <td>
                                    <code>{{ $category->slug }}</code>
                                </td>
                                <td>
                                    {{ $category->sort_order }}
                                </td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="status-pill status-active">
                                            <span class="dot active-dot"></span> Active
                                        </span>
                                    @else
                                        <span class="status-pill status-inactive">
                                            <span class="dot inactive-dot"></span> Inactive
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="admin-cat-pill">
                                        {{ $category->products_count ?? $category->products()->count() }} items
                                    </span>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; gap: 8px; align-items: center; justify-content: flex-end;">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="action-btn action-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #68746b;">
                                    No categories found. Click "Add Category" to create your first one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container -->
            @if ($categories->hasPages())
                <div style="padding: 16px 24px; border-top: 1px solid #e1e7e0; background: #f8faf9;">
                    {{ $categories->links() }}
                </div>
            @endif

        </div>
    </div>
</body>
</html>
