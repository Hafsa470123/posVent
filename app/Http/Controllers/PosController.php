<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PosController extends Controller
{
    public function index()
    {
        $produits = Product::all();
        $categorys = Category::all();
        return view('pos.index', compact('produits', 'categorys'));
    }

public function store(Request $request)
{
    // 1️⃣ Validation 
    $request->validate([
        'customer_name' => 'nullable|string',
        'employee_name' => 'nullable|string',
        'vat_type' => 'required',
        'payment_method' => 'required',
        'payment_received' => 'required|numeric',
        'discount' => 'nullable|numeric',
        'items' => 'required|array',
        'items.*.product_name' => 'required',
        'items.*.quantity' => 'required|integer',
        'items.*.rate' => 'required|numeric',
    ]);

    // 2️⃣ تحديد نسبة TVA
    if ($request->vat_type == 'Standard') {
        $vatRate = 5;
    } elseif ($request->vat_type == 'Reduced') {
        $vatRate = 2.5;
    } else {
        $vatRate = 0;
    }

    // 3️⃣ إنشاء الفاتورة
    $invoice = Invoice::create([
        'customer_name' => $request->customer_name,
        'employee_name' => $request->employee_name,
        'discount' => $request->discount ?? 0,
        'vat_type' => $request->vat_type,
        'vat_rate' => $vatRate,
        'payment_method' => $request->payment_method,
        'payment_received' => $request->payment_received,
        'status' => $request->status ?? 'completed',
    ]);

    // 4️⃣ إضافة المنتجات (Invoice Items)
    foreach ($request->items as $item) {
        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'product_id' => $item['product_id'] ?? null,
            'product_name' => $item['product_name'],
            'quantity' => $item['quantity'],
            'rate' => $item['rate'],
        ]);
    }

    // 5️⃣ حساب المجموع (إذا عندك function)
    $invoice->calculateTotals();

    return redirect()->route('invoices.show', $invoice->id)
        ->with('success', 'Facture créée avec succès');
}

}