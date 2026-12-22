<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotations History | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .table-responsive { width: 100%; overflow-x: auto; margin-top: 15px; }
        .data-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .data-table th { background: #f8fafc; font-weight: 600; color: #334155; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-sent { background: #dcfce7; color: #15803d; }
        .badge-draft { background: #fef3c7; color: #b45309; }
        .badge-completed { background: #e0f2fe; color: #0369a1; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-bar input { flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
    </style>
</head>
<body class="admin-body">
    <main class="container admin-container">
        <header class="header">
            <div>
                <h1>Quotations History</h1>
                <p>Manage and view past price estimates</p>
            </div>
            <a href="{{ route('admin.quotations.create') }}" class="button primary" style="background: #10b981;">
                + New Quotation
            </a>
        </header>

        <section class="panel">
            <form method="GET" action="{{ route('admin.quotations.index') }}" class="search-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Quotation #, Customer Name, or Phone...">
                <button type="submit" class="button secondary">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.quotations.index') }}" class="button secondary">Clear</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Quotation #</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Items</th>
                            <th>Grand Total</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quotations as $quote)
                            <tr>
                                <td><strong>{{ $quote->quotation_number }}</strong></td>
                                <td>{{ $quote->customer_name }}</td>
                                <td>{{ $quote->customer_phone ?? '-' }}</td>
                                <td>{{ $quote->items_count }} item(s)</td>
                                <td><strong>Rs. {{ number_format($quote->grand_total, 2) }}</strong></td>
                                <td>{{ $quote->created_at->format('d M, Y') }}</td>
                                <td><span class="badge badge-{{ $quote->status }}">{{ $quote->status }}</span></td>
                                <td>
                                    <a href="{{ route('admin.quotations.show', $quote->id) }}" class="button secondary" style="padding: 4px 8px; font-size: 12px;">
                                        View / Print / Share 💬
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; color: #64748b; padding: 30px;">
                                    No quotations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 15px;">
                {{ $quotations->links() }}
            </div>
        </section>
    </main>
</body>
</html>
