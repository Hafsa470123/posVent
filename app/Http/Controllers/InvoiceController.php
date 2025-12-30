<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;




class InvoiceController extends Controller
{
    // عرض جميع الفواتير
    public function index()
    {
        $invoices = Invoice::latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    // فتح فورم إنشاء فاتورة
    public function create()
    {
        $products = Product::all();
        return view('invoices.create', compact('products'));
    }

    // تخزين الفاتورة


public function store(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string',
        'items' => 'required|array',
    ]);

    // 1️⃣ إنشاء الفاتورة
    $invoice = Invoice::create([
        'customer_name'  => $request->customer_name,
        'invoice_number' => 'INV-' . date('Y') . '-' . str_pad(
            Invoice::max('id') + 1, 6, '0', STR_PAD_LEFT
        ),
    ]);

    // 2️⃣ إضافة المنتجات
    foreach ($request->items as $item) {

        // ✅ تعريف product
        $product = Product::findOrFail($item['product_id']);

        $quantity  = $item['quantity'] ?? 1;
        $unitPrice = $product->price; // من DB
        $lineTotal = $quantity * $unitPrice;

        InvoiceItem::create([
            'invoice_id'   => $invoice->id,
            'product_id'   => $product->id,
            'product_name' => $product->name, // ✅ دابا معرف
            'quantity'     => $quantity,
            'unit_price'   => $unitPrice,
            'total'        => $lineTotal,
        ]);
    }

    return redirect()->route('invoices.index')
        ->with('success', 'Facture créée avec succès');
}



    // عرض فاتورة وحدة
    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    // حذف فاتورة
    public function destroy($id)
    {
        Invoice::findOrFail($id)->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Facture supprimée');
    }

     public function print($id)
    {
        $invoice = Invoice::with(['items.product', 'customer', 'employee'])->findOrFail($id);
        return view('invoices.print', compact('invoice'));
    }
    
}
