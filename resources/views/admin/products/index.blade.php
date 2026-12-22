<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-products-body">
    <div class="admin-products-container">

        <!-- Header Section -->
        <div class="admin-top-header">
            <div>
                <h1>Manage Products</h1>
                <p>Rathore Hardware &amp; Sanitary Store</p>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="{{ route('admin.categories.index') }}" class="admin-btn admin-btn-secondary" style="background: #e8f5e9; color: #174c38; border-color: #c8d3c6;">
                    <span>Manage Categories</span>
                </a>
                <a href="{{ route('dashboard') }}" class="admin-btn admin-btn-secondary">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Back to Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Success Alert Banner -->
        @if (session('success'))
            <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Main Panel -->
        <div class="admin-panel">

            <!-- Panel Header / Summary -->
            <div class="admin-panel-header">
                <div>
                    <h2>Product Catalogue</h2>
                    <p>View and manage inventory items across all categories.</p>
                </div>

                <div class="admin-panel-actions">
                    <span class="admin-badge">
                        Total Products: <strong>{{ $products->total() }}</strong>
                    </span>

                    <a href="{{ route('admin.products.create') }}" class="admin-btn admin-btn-primary">
                        <span>+</span>
                        <span>Add Product</span>
                    </a>
                    <!-- New Quotation Generator Button -->
                    <a href="{{ route('admin.quotations.create') }}" class="button" style="background: #10b981; color: white; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-weight: 500;">
                        📄 New Quotation
                    </a>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div style="padding: 16px 24px; background: #f8faf9; border-bottom: 1px solid #e1e7e0;">
                <form method="GET" action="{{ route('admin.products.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Filter by product name or brand..."
                        style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; min-width: 240px; font-size: 14px; outline: none;"
                    >

                    <select name="category_id" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: white; outline: none;">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: white; outline: none;">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="admin-btn admin-btn-primary" style="padding: 8px 16px; font-size: 13px;">Filter</button>

                    @if(request()->anyFilled(['search', 'category_id', 'status']))
                        <a href="{{ route('admin.products.index') }}" class="admin-btn admin-btn-secondary" style="padding: 8px 14px; font-size: 13px; text-decoration: none; line-height: normal;">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Table Container -->
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td style="font-weight: 600; color: #103828;">
                                    {{ $product->name }}
                                </td>
                                <td>
                                    {{ $product->brand ?: '—' }}
                                </td>
                                <td>
                                    <span class="admin-cat-pill">
                                        {{ $product->productCategory?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $product->unit ?: '—' }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle status">
                                            @if ($product->is_active)
                                                <span class="status-pill status-active">
                                                    <span class="dot active-dot"></span> Active
                                                </span>
                                            @else
                                                <span class="status-pill status-inactive">
                                                    <span class="dot inactive-dot"></span> Inactive
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; gap: 8px; align-items: center; justify-content: flex-end;">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="action-btn action-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="margin: 0;">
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
                                    No products found matching your filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container -->
            @if ($products->hasPages())
                <div style="padding: 16px 24px; border-top: 1px solid #e1e7e0; background: #f8faf9;">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
</body>
</html>
