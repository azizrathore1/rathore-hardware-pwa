<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quotation | Rathore Hardware</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .quotation-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .quotation-table th, .quotation-table td { padding: 10px; border: 1px solid #e2e8f0; text-align: left; }
        .quotation-table th { background: #f8fafc; font-size: 14px; }
        .btn-remove { background: #ef4444; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
        .btn-add { background: #10b981; color: white; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-weight: 500; }
        .totals-box { background: #f8fafc; padding: 15px; border-radius: 8px; max-width: 350px; margin-left: auto; border: 1px solid #e2e8f0; }
        .totals-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 15px; }
        .totals-row.grand { font-weight: bold; font-size: 18px; border-top: 1px solid #cbd5e1; padding-top: 8px; }
    </style>
</head>
<body class="admin-body">
    <main class="container admin-container" style="max-width: 1000px;">
        <header class="header">
            <div>
                <h1>Generate Price Quotation</h1>
                <p>Rathore Hardware &amp; Sanitary Store, Kunjah</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="button secondary">Back to Products</a>
        </header>

        <section class="panel">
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

            <form action="{{ route('admin.quotations.store') }}" method="POST">
                @csrf

                <!-- Customer Details -->
                <div class="form-grid" style="margin-bottom: 25px;">
                    <div class="field">
                        <label for="customer_name">Customer Name *</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required placeholder="e.g. Malik Usman">
                    </div>
                    <div class="field">
                        <label for="customer_phone">Customer WhatsApp / Phone</label>
                        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="e.g. 03001234567">
                    </div>
                </div>

                <!-- Line Items Table -->
                <h3>Quotation Items</h3>
                <p class="help">Select items from your inventory or customize rates for this specific quote.</p>

                <table class="quotation-table" id="items-table">
                    <thead>
                        <tr>
                            <th style="width: 35%;">Product</th>
                            <th style="width: 15%;">Brand</th>
                            <th style="width: 12%;">Unit</th>
                            <th style="width: 12%;">Qty</th>
                            <th style="width: 16%;">Price (PKR)</th>
                            <th style="width: 10%;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        <!-- Dynamic rows will be inserted here -->
                    </tbody>
                </table>

                <button type="button" class="btn-add" onclick="addRow()">+ Add Another Item</button>

                <!-- Totals & Notes -->
                <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="field">
                        <label for="notes">Quotation Notes / Terms</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="e.g. Prices valid for 3 days. Delivery charges extra.">{{ old('notes') }}</textarea>
                    </div>

                    <div class="totals-box">
                        <div class="totals-row">
                            <span>Subtotal:</span>
                            <span id="subtotal-display">Rs. 0.00</span>
                        </div>
                        <div class="totals-row">
                            <span>Discount (PKR):</span>
                            <input type="number" step="0.01" id="discount" name="discount" value="{{ old('discount', 0) }}" oninput="calculateTotals()" style="width: 100px; padding: 4px; text-align: right;">
                        </div>
                        <div class="totals-row grand">
                            <span>Grand Total:</span>
                            <span id="grandtotal-display">Rs. 0.00</span>
                        </div>
                    </div>
                </div>

                <div class="actions" style="margin-top: 30px;">
                    <button type="submit" class="button primary">Save &amp; Generate Quotation</button>
                    <a href="{{ route('admin.products.index') }}" class="button secondary">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <script>
        const products = @json($products);
        let rowIndex = 0;

        function addRow(selectedProduct = null) {
            const tbody = document.getElementById('items-body');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <select name="items[${rowIndex}][product_id]" onchange="productSelected(this)" required style="width: 100%; padding: 6px;">
                        <option value="">Select product...</option>
                        ${products.map(p => `<option value="${p.id}" ${selectedProduct && selectedProduct.id == p.id ? 'selected' : ''}>${p.name}</option>`).join('')}
                    </select>
                    <input type="hidden" name="items[${rowIndex}][product_name]" value="${selectedProduct ? selectedProduct.name : ''}">
                </td>
                <td><input type="text" name="items[${rowIndex}][brand]" value="${selectedProduct && selectedProduct.brand ? selectedProduct.brand : ''}" style="width: 100%; padding: 6px;" readonly></td>
                <td><input type="text" name="items[${rowIndex}][unit]" value="${selectedProduct && selectedProduct.unit ? selectedProduct.unit : 'Pc'}" style="width: 100%; padding: 6px;"></td>
                <td><input type="number" name="items[${rowIndex}][quantity]" value="1" min="1" oninput="calculateTotals()" style="width: 100%; padding: 6px;" required></td>
                <td><input type="number" step="0.01" name="items[${rowIndex}][unit_price]" value="${selectedProduct && selectedProduct.price ? selectedProduct.price : '0'}" oninput="calculateTotals()" style="width: 100%; padding: 6px;" required></td>
                <td><button type="button" class="btn-remove" onclick="removeRow(this)">X</button></td>
            `;
            tbody.appendChild(tr);
            rowIndex++;
            calculateTotals();
        }

        function productSelected(selectElement) {
            const productId = selectElement.value;
            const row = selectElement.closest('tr');
            const product = products.find(p => p.id == productId);

            if (product) {
                row.querySelector('input[name*="[product_name]"]').value = product.name;
                row.querySelector('input[name*="[brand]"]').value = product.brand || '';
                row.querySelector('input[name*="[unit]"]').value = product.unit || 'Pc';
                row.querySelector('input[name*="[unit_price]"]').value = product.price || 0;
            }
            calculateTotals();
        }

        function removeRow(btn) {
            btn.closest('tr').remove();
            calculateTotals();
        }

        function calculateTotals() {
            let subtotal = 0;
            document.querySelectorAll('#items-body tr').forEach(row => {
                const qty = parseFloat(row.querySelector('input[name*="[quantity]"]').value) || 0;
                const price = parseFloat(row.querySelector('input[name*="[unit_price]"]').value) || 0;
                subtotal += qty * price;
            });

            const discount = parseFloat(document.getElementById('discount').value) || 0;
            let grandTotal = subtotal - discount;
            if (grandTotal < 0) grandTotal = 0;

            document.getElementById('subtotal-display').innerText = 'Rs. ' + subtotal.toLocaleString('en-PK', {minimumFractionDigits: 2});
            document.getElementById('grandtotal-display').innerText = 'Rs. ' + grandTotal.toLocaleString('en-PK', {minimumFractionDigits: 2});
        }

        // Add initial row on load
        window.addEventListener('DOMContentLoaded', () => {
            addRow();
        });
    </script>
</body>
</html>
