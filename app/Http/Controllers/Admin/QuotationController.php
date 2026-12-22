<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::withCount('items')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $quotations = $query->paginate(15);

        return view('admin.quotations.index', compact('quotations'));
    }
    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'brand', 'unit', 'price']);

        return view('admin.quotations.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'discount'       => ['nullable', 'numeric', 'min:0'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.product_name' => ['required', 'string', 'max:255'],
            'items.*.quantity'     => ['required', 'integer', 'min:1'],
            'items.*.unit_price'   => ['required', 'numeric', 'min:0'],
        ]);

        $quotationNumber = 'RHS-QUO-' . date('Ym') . '-' . Str::padLeft(Quotation::count() + 1, 3, '0');

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $discount = $validated['discount'] ?? 0;
        $grandTotal = max(0, $subtotal - $discount);

        $quotation = Quotation::create([
            'quotation_number' => $quotationNumber,
            'customer_name'    => $validated['customer_name'],
            'customer_phone'   => $validated['customer_phone'],
            'subtotal'         => $subtotal,
            'discount'         => $discount,
            'grand_total'      => $grandTotal,
            'notes'            => $validated['notes'],
            'status'           => 'sent',
        ]);

        foreach ($validated['items'] as $item) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'product_id'   => $item['product_id'] ?? null,
                'product_name' => $item['product_name'],
                'brand'        => $item['brand'] ?? null,
                'unit'         => $item['unit'] ?? 'Pc',
                'quantity'     => $item['quantity'],
                'unit_price'   => $item['unit_price'],
                'total_price'  => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully!');
    }

    public function show($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        return view('admin.quotations.show', compact('quotation'));
    }
}
