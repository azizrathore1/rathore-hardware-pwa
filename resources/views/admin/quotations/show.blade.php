<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation {{ $quotation->quotation_number }} | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .invoice-box { max-width: 800px; margin: 30px auto; background: #fff; padding: 30px; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 20px; }
        .store-title { font-size: 22px; font-weight: bold; color: #0f172a; }
        .store-sub { font-size: 13px; color: #64748b; }
        .invoice-details { display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 14px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .invoice-table th, .invoice-table td { padding: 10px 12px; border: 1px solid #e2e8f0; font-size: 14px; text-align: left; }
        .invoice-table th { background: #f8fafc; font-weight: 600; }
        .text-right { text-align: right !important; }
        .totals-section { width: 300px; margin-left: auto; font-size: 14px; }
        .totals-line { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f1f5f9; }
        .totals-line.grand { font-weight: bold; font-size: 16px; border-top: 2px solid #0f172a; border-bottom: none; margin-top: 5px; padding-top: 8px; }
        .action-bar { display: flex; gap: 12px; justify-content: center; margin-top: 30px; }
        .btn-print { background: #0284c7; color: white; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; text-decoration: none; }
        .btn-whatsapp { background: #16a34a; color: white; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        @media print {
            body { background: white; }
            .action-bar, .header, header { display: none !important; }
            .invoice-box { border: none; box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body class="admin-body">
    <main class="container admin-container">
        <div class="action-bar">
            <a href="{{ route('admin.products.index') }}" class="button secondary">← Back to Dashboard</a>
            <button onclick="window.print()" class="btn-print">🖨️ Print Quotation</button>
            <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $quotation->customer_phone) }}&text={{ urlencode(
                '*RATHORE HARDWARE & SANITARY STORE* Kunjah\n' .
                'Quotation #: ' . $quotation->quotation_number . '\n' .
                'Customer: ' . $quotation->customer_name . '\n\n' .
                'Items:\n' .
                collect($quotation->items)->map(fn($item) => '• ' . $item->product_name . ($item->brand ? ' (' . $item->brand . ')' : '') . ' - ' . $item->quantity . ' ' . $item->unit . ' @ Rs. ' . number_format($item->unit_price, 2) . ' = Rs. ' . number_format($item->total_price, 2))->implode('\n') . '\n\n' .
                ($quotation->discount > 0 ? 'Discount: Rs. ' . number_format($quotation->discount, 2) . '\n' : '') .
                '*Grand Total: Rs. ' . number_format($quotation->grand_total, 2) . '*\n\n' .
                ($quotation->notes ? 'Notes: ' . $quotation->notes . '\n\n' : '') .
                'Thank you for your business!'
            ) }}" target="_blank" class="btn-whatsapp">
                💬 Share via WhatsApp
            </a>
        </div>

        <div class="invoice-box">
            <div class="invoice-header">
                <div>
                    <div class="store-title">Rathore Hardware &amp; Sanitary Store</div>
                    <div class="store-sub">Main Bazar / Kunjah, Gujrat, Punjab</div>
                    <div class="store-sub">Brands: PLASCO, NAWAB, ACCUFIT, BURJ, JAMIL, Master Rolex</div>
                </div>
                <div style="text-align: right;">
                    <strong>QUOTATION</strong>
                    <div class="store-sub"># {{ $quotation->quotation_number }}</div>
                    <div class="store-sub">Date: {{ $quotation->created_at->format('d M, Y') }}</div>
                </div>
            </div>

            <div class="invoice-details">
                <div>
                    <strong>Prepared For:</strong><br>
                    {{ $quotation->customer_name }}<br>
                    @if($quotation->customer_phone)
                        Phone: {{ $quotation->customer_phone }}
                    @endif
                </div>
                <div style="text-align: right;">
                    <strong>Status:</strong> <span style="text-transform: uppercase; color: #16a34a; font-weight: bold;">{{ $quotation->status }}</span>
                </div>
            </div>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 40%;">Product Description</th>
                        <th style="width: 15%;">Brand</th>
                        <th style="width: 10%;">Qty</th>
                        <th style="width: 15%;" class="text-right">Unit Price</th>
                        <th style="width: 15%;" class="text-right">Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quotation->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->brand ?? '-' }}</td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="text-right">Rs. {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 20px;">
                <div style="max-width: 400px; font-size: 13px; color: #475569;">
                    @if($quotation->notes)
                        <strong>Notes / Terms:</strong><br>
                        {{ $quotation->notes }}
                    @endif
                </div>

                <div class="totals-section">
                    <div class="totals-line">
                        <span>Subtotal:</span>
                        <span>Rs. {{ number_format($quotation->subtotal, 2) }}</span>
                    </div>
                    @if($quotation->discount > 0)
                        <div class="totals-line">
                            <span>Discount:</span>
                            <span>- Rs. {{ number_format($quotation->discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="totals-line grand">
                        <span>Grand Total:</span>
                        <span>Rs. {{ number_format($quotation->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div style="margin-top: 50px; border-top: 1px dashed #cbd5e1; padding-top: 15px; text-align: center; font-size: 12px; color: #94a3b8;">
                Thank you for choosing Rathore Hardware &amp; Sanitary Store. For inquiries, contact us via WhatsApp or visit our store in Kunjah.
            </div>
        </div>
    </main>
</body>
</html>
