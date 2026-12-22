<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rathore Hardware — Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Quick Actions -->
            <div style="display: flex; gap: 12px; margin-bottom: 25px;">
                <a href="{{ route('admin.products.create') }}" style="background: #2563eb; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 500;">
                    + Add Product
                </a>
                <a href="{{ route('admin.quotations.create') }}" style="background: #10b981; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 500;">
                    📄 Generate Quotation
                </a>
                <a href="{{ route('admin.quotations.index') }}" style="background: #0f172a; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 500;">
                    📋 View All Quotations
                </a>
            </div>

            <!-- Analytics Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 13px; color: #64748b; text-transform: uppercase; font-weight: 600;">Total Products</div>
                    <div style="font-size: 28px; font-weight: bold; color: #0f172a; margin-top: 5px;">{{ $totalProducts }}</div>
                    <div style="font-size: 12px; color: #16a34a; margin-top: 4px;">{{ $activeProducts }} Active on Storefront</div>
                </div>

                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 13px; color: #64748b; text-transform: uppercase; font-weight: 600;">Categories</div>
                    <div style="font-size: 28px; font-weight: bold; color: #0f172a; margin-top: 5px;">{{ $totalCategories }}</div>
                </div>

                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 13px; color: #64748b; text-transform: uppercase; font-weight: 600;">Quotations Generated</div>
                    <div style="font-size: 28px; font-weight: bold; color: #0f172a; margin-top: 5px;">{{ $totalQuotations }}</div>
                </div>
            </div>

            <!-- Recent Quotations List -->
            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <h3 style="font-size: 16px; font-weight: bold; margin-bottom: 15px;">Recent Quotations</h3>
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                            <th style="padding: 8px;">Quotation #</th>
                            <th style="padding: 8px;">Customer</th>
                            <th style="padding: 8px;">Grand Total</th>
                            <th style="padding: 8px;">Date</th>
                            <th style="padding: 8px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentQuotations as $q)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 8px;"><strong>{{ $q->quotation_number }}</strong></td>
                                <td style="padding: 8px;">{{ $q->customer_name }}</td>
                                <td style="padding: 8px;">Rs. {{ number_format($q->grand_total, 2) }}</td>
                                <td style="padding: 8px;">{{ $q->created_at->format('d M, Y') }}</td>
                                <td style="padding: 8px;">
                                    <a href="{{ route('admin.quotations.show', $q->id) }}" style="color: #2563eb; text-decoration: underline;">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 15px; text-align: center; color: #64748b;">No quotations generated yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
