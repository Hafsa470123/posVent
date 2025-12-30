@extends('layouts.app')

@section('title', 'Créer Facture')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('invoices.index') }}" class="hover:text-blue-200">
                <i class="fas fa-arrow-left"></i>
            </a>
            <span class="font-semibold">Factures</span>
        </div>
        <h1 class="text-lg font-bold">Créer une Facture</h1>
        <div class="w-6"></div>
    </div>

    <!-- Messages d'erreur -->
    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST" id="invoiceForm">
        @csrf
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Panel - Products -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">
                        <i class="fas fa-box mr-2"></i>Sélection des Produits
                    </h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Choisir une Catégorie</label>
                        <select id="categoryFilter" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Toutes les catégories</option>
                            @foreach($products->unique('category_id')->pluck('category') as $category)
                                @if($category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <input type="text" 
                               id="productSearch" 
                               placeholder="Rechercher un produit..." 
                               class="w-full border rounded-lg px-3 py-2 mt-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Product Grid -->
                    <div class="border rounded-lg p-4 bg-gray-50 max-h-96 overflow-y-auto">
                        <div class="grid grid-cols-3 gap-3" id="productGrid">
                            @forelse($products as $product)
                            <button type="button" 
                                class="product-btn p-4 rounded-lg text-white hover:opacity-80 transition shadow-md" 
                                style="background-color: {{ $product->color ?? '#3B82F6' }}"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-category="{{ $product->category_id }}">
                                <div class="text-sm font-semibold truncate">{{ $product->name }}</div>
                                <div class="text-xs mt-1">{{ number_format($product->price, 2) }} AED</div>
                            </button>
                            @empty
                            <div class="col-span-3 text-center py-8 text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-2"></i>
                                <p>Aucun produit disponible</p>
                                <a href="{{ route('products.create') }}" class="text-blue-600 hover:underline text-sm">
                                    Créer un produit
                                </a>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Invoice -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">
                        <i class="fas fa-file-invoice mr-2"></i>Détails de la Facture
                    </h3>

                    <!-- Invoice Table -->
                    <div class="overflow-x-auto mb-4 border rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 text-left">Article</th>
                                    <th class="p-2 text-center w-20">Qté</th>
                                    <th class="p-2 text-center w-24">Prix</th>
                                    <th class="p-2 text-center w-24">Total</th>
                                    <th class="p-2 text-center w-12"></th>
                                </tr>
                            </thead>
                            <tbody id="invoiceItems">
                                <!-- Items will be added here dynamically -->
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="addProductBtn" class="w-full bg-blue-500 text-white py-2 rounded-lg mb-4 hover:bg-blue-600 transition">
                        <i class="fas fa-plus mr-2"></i>Ajouter un Article Manuel
                    </button>

                    <!-- Customer & Employee -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">
                                <i class="fas fa-user text-blue-500 mr-1"></i>Nom du Client
                            </label>
                            <input type="text" 
                                   name="customer_name" 
                                   value="{{ old('customer_name') }}"
                                   placeholder="Client" 
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">
                                <i class="fas fa-user-tie text-yellow-500 mr-1"></i>Nom de l'Employé
                            </label>
                            <input type="text" 
                                   name="employee_name" 
                                   value="{{ old('employee_name', Auth::user()->name) }}"
                                   placeholder="Employé" 
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- VAT & Payment -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Type de TVA</label>
                            <select class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                    name="vat_type" 
                                    id="vatType">
                                <option value="Standard" selected>Standard (5%)</option>
                                <option value="Reduced">Réduit (2.5%)</option>
                                <option value="Zero">Zéro (0%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Méthode de Paiement</label>
                            <select class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                    name="payment_method">
                                <option value="Cash" selected>Espèces</option>
                                <option value="Card">Carte</option>
                                <option value="Bank Transfer">Virement Bancaire</option>
                            </select>
                        </div>
                    </div>

                    <!-- Payment & Discount -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Paiement Reçu (AED)</label>
                            <input type="number" 
                                   name="payment_received" 
                                   id="paymentReceived" 
                                   value="0.00" 
                                   step="0.01" 
                                   min="0" 
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Remise (AED)</label>
                            <input type="number" 
                                   name="discount" 
                                   id="discount" 
                                   value="0.00" 
                                   step="0.01" 
                                   min="0" 
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-2 mb-4 text-sm bg-blue-50 p-4 rounded-lg">
                        <div class="flex justify-between">
                            <span class="text-gray-700">Sous-total:</span>
                            <span id="subtotal" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Montant HT:</span>
                            <span id="amountExVAT" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Montant TVA:</span>
                            <span id="vatAmount" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-blue-600 pt-2 border-t border-blue-300">
                            <span>Total TTC:</span>
                            <span id="totalAmount">0.00 AED</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-blue-200">
                            <span class="text-gray-700">Solde Dû:</span>
                            <span id="balanceDue" class="font-semibold text-red-600">0.00 AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Monnaie Rendue:</span>
                            <span id="changeDue" class="font-semibold text-green-600">0.00 AED</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" 
                                onclick="window.location.href='{{ route('invoices.index') }}'" 
                                class="bg-red-500 text-white py-3 rounded-lg hover:bg-red-600 transition">
                            <i class="fas fa-times mr-1"></i>Annuler
                        </button>
                        <button type="submit" 
                                name="status" 
                                value="hold" 
                                class="bg-yellow-500 text-white py-3 rounded-lg hover:bg-yellow-600 transition">
                            <i class="fas fa-pause mr-1"></i>En Attente
                        </button>
                        <button type="submit" 
                                name="status" 
                                value="completed" 
                                class="bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-check mr-1"></i>Valider
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let items = [];

    function getVATRate() {
        const vatType = document.getElementById('vatType').value;
        const rates = {
            'Standard': 5.00,
            'Reduced': 2.50,
            'Zero': 0.00
        };
        return rates[vatType] || 5.00;
    }

    function addInvoiceItem(productId = '', productName = '', rate = 0) {
        const item = {
            id: Date.now(),
            product_id: productId,
            product_name: productName,
            quantity: 1,
            rate: parseFloat(rate) || 0
        };
        
        items.push(item);
        renderItems();
    }

    function renderItems() {
        const tbody = document.getElementById('invoiceItems');
        tbody.innerHTML = '';
        
        if (items.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        <i class="fas fa-shopping-cart text-3xl mb-2 block"></i>
                        Aucun article ajouté
                    </td>
                </tr>
            `;
            calculateTotals();
            return;
        }
        
        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.className = 'border-b hover:bg-gray-50';
            row.dataset.itemId = item.id;
            
            row.innerHTML = `
                <td class="p-2">
                    <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                    <input type="text" 
                           name="items[${index}][product_name]" 
                           value="${item.product_name}" 
                           class="w-full border rounded px-2 py-1 text-sm" 
                           placeholder="Nom du produit" 
                           required
                           onchange="updateItemName(${item.id}, this.value)">
                </td>
                <td class="p-2">
                    <input type="number" 
                           name="items[${index}][quantity]" 
                           value="${item.quantity}" 
                           min="1" 
                           class="w-full border rounded px-2 py-1 text-sm text-center" 
                           required
                           onchange="updateItemQty(${item.id}, this.value)">
                </td>
                <td class="p-2">
                    <input type="number" 
                           name="items[${index}][rate]" 
                           value="${item.rate}" 
                           step="0.01" 
                           min="0" 
                           class="w-full border rounded px-2 py-1 text-sm text-center" 
                           required
                           onchange="updateItemRate(${item.id}, this.value)">
                </td>
                <td class="p-2 text-center font-semibold text-blue-600">
                    ${(item.quantity * item.rate).toFixed(2)}
                </td>
                <td class="p-2 text-center">
                    <button type="button" 
                            class="text-red-500 hover:text-red-700" 
                            onclick="deleteItem(${item.id})"
                            title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            
            tbody.appendChild(row);
        });

        calculateTotals();
    }

    function updateItemName(id, value) {
        const item = items.find(i => i.id === id);
        if (item) item.product_name = value;
    }

    function updateItemQty(id, value) {
        const item = items.find(i => i.id === id);
        if (item) {
            item.quantity = parseInt(value) || 1;
            renderItems();
        }
    }

    function updateItemRate(id, value) {
        const item = items.find(i => i.id === id);
        if (item) {
            item.rate = parseFloat(value) || 0;
            renderItems();
        }
    }

    function deleteItem(id) {
        items = items.filter(i => i.id !== id);
        renderItems();
    }

    function calculateTotals() {
        let subtotal = 0;

        items.forEach(item => {
            subtotal += item.quantity * item.rate;
        });

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const amountExVAT = Math.max(0, subtotal - discount);
        const vatRate = getVATRate();
        const vatAmount = amountExVAT * (vatRate / 100);
        const totalAmount = amountExVAT + vatAmount;
        const paymentReceived = parseFloat(document.getElementById('paymentReceived').value) || 0;
        const balanceDue = Math.max(0, totalAmount - paymentReceived);
        const changeDue = Math.max(0, paymentReceived - totalAmount);

        document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' AED';
        document.getElementById('amountExVAT').textContent = amountExVAT.toFixed(2) + ' AED';
        document.getElementById('vatAmount').textContent = vatAmount.toFixed(2) + ' AED';
        document.getElementById('totalAmount').textContent = totalAmount.toFixed(2) + ' AED';
        document.getElementById('balanceDue').textContent = balanceDue.toFixed(2) + ' AED';
        document.getElementById('changeDue').textContent = changeDue.toFixed(2) + ' AED';
    }

    // Add manual product button
    document.getElementById('addProductBtn').addEventListener('click', () => {
        addInvoiceItem('', '', 0);
    });

    // Product grid buttons
    document.querySelectorAll('.product-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const productId = btn.dataset.id;
            const productName = btn.dataset.name;
            const productPrice = btn.dataset.price;
            addInvoiceItem(productId, productName, productPrice);
        });
    });

    // Payment, discount and VAT type inputs
    document.getElementById('paymentReceived').addEventListener('input', calculateTotals);
    document.getElementById('discount').addEventListener('input', calculateTotals);
    document.getElementById('vatType').addEventListener('change', calculateTotals);

    // Category filter
    document.getElementById('categoryFilter').addEventListener('change', function() {
        const categoryId = this.value;
        const products = document.querySelectorAll('.product-btn');
        
        products.forEach(product => {
            if (categoryId === '' || product.dataset.category === categoryId) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    });

    // Product search
    document.getElementById('productSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const products = document.querySelectorAll('.product-btn');
        
        products.forEach(product => {
            const productName = product.dataset.name.toLowerCase();
            if (productName.includes(searchTerm)) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    });

    // Form validation
    document.getElementById('invoiceForm').addEventListener('submit', function(e) {
        if (items.length === 0) {
            e.preventDefault();
            alert('⚠️ Veuillez ajouter au moins un produit à la facture');
            return false;
        }
        
        return true;
    });

    // Initial render
    renderItems();
</script>
@endpush
@endsection