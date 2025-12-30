@extends('layouts.app')

@section('title', 'Point de Vente')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-purple-600 text-white p-4 rounded-t-lg">
        <h1 class="text-2xl font-bold">
            <i class="fas fa-cash-register mr-2"></i>Point de Vente (POS)
        </h1>
    </div>

    <form action="{{ route('pos.store') }}" method="POST" id="posForm">
        @csrf
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Panel - Products -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">
                        <i class="fas fa-box mr-2"></i>Produits Disponibles
                    </h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Catégorie</label>
                        <select id="categoryFilter" class="w-full border rounded-lg px-3 py-2 mb-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">Toutes les catégories</option>
                            @foreach($categorys as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" 
                               id="productSearch" 
                               placeholder="🔍 Rechercher un produit..." 
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <!-- Product Grid with proper scroll -->
                    <div class="border-2 border-gray-200 rounded-lg p-3 bg-gray-50" style="height: 500px; overflow-y: auto;">
                        @if($produits->isEmpty())
                        <div class="flex flex-col items-center justify-center h-full text-gray-500">
                            <i class="fas fa-box-open text-6xl mb-4"></i>
                            <p class="text-lg font-semibold">Aucun produit disponible</p>
                            <a href="{{ route('products.create') }}" class="text-purple-600 hover:underline mt-2">
                                + Ajouter des produits
                            </a>
                        </div>
                        @else
                        <div class="grid grid-cols-3 gap-3" id="productGrid">
                            @foreach($produits as $product)
                            <button type="button" 
                                class="product-btn p-4 rounded-lg text-white hover:opacity-90 hover:scale-105 transition-all shadow-md" 
                                style="background-color: {{ $product->color ?? '#3B82F6' }}; min-height: 80px;"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-category="{{ $product->category_id }}">
                                <div class="text-sm font-semibold truncate">{{ $product->name }}</div>
                                <div class="text-xs mt-1">{{ number_format($product->price, 2) }} AED</div>
                            </button>
                            @endforeach
                        </div>
                        
                        <!-- No results message -->
                        <div id="noResults" class="hidden text-center py-8 text-gray-500">
                            <i class="fas fa-search text-4xl mb-2"></i>
                            <p>Aucun produit trouvé</p>
                        </div>
                        @endif
                    </div>

                    <!-- Products count -->
                    <div class="mt-2 text-sm text-gray-600">
                        <span id="visibleCount">{{ $produits->count() }}</span> produit(s) affiché(s)
                    </div>
                </div>

                <!-- Right Panel - Invoice -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">
                        <i class="fas fa-file-invoice mr-2"></i>Facture en cours
                    </h3>

                    <!-- Invoice Table -->
                    <div class="overflow-x-auto mb-4 border rounded-lg" style="max-height: 250px; overflow-y: auto;">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 sticky top-0">
                                <tr>
                                    <th class="p-2 text-left">Article</th>
                                    <th class="p-2 text-center w-20">Qté</th>
                                    <th class="p-2 text-center w-24">Prix</th>
                                    <th class="p-2 text-center w-24">Total</th>
                                    <th class="p-2 text-center w-12"></th>
                                </tr>
                            </thead>
                            <tbody id="invoiceItems">
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400">
                                        <i class="fas fa-shopping-cart text-4xl mb-2 block"></i>
                                        Cliquez sur un produit pour commencer
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="addProductBtn" class="w-full bg-blue-500 text-white py-2 rounded-lg mb-4 hover:bg-blue-600 transition">
                        <i class="fas fa-plus mr-2"></i>Ajouter Article Manuel
                    </button>

                    <!-- Customer & Employee -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">
                                <i class="fas fa-user text-purple-500 mr-1"></i>Nom Client
                            </label>
                            <input type="text" 
                                   name="customer_name" 
                                   placeholder="Client" 
                                   class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">
                                <i class="fas fa-user-tie text-yellow-500 mr-1"></i>Nom Employé
                            </label>
                            <input type="text" 
                                   name="employee_name" 
                                   value="{{ Auth::user()->name }}"
                                   placeholder="Employé" 
                                   class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- VAT & Payment -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Type TVA</label>
                            <select class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500" 
                                    name="vat_type" 
                                    id="vatType">
                                <option value="Standard" selected>Standard (5%)</option>
                                <option value="Reduced">Réduit (2.5%)</option>
                                <option value="Zero">Zéro (0%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Méthode Paiement</label>
                            <select class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500" 
                                    name="payment_method">
                                <option value="Cash" selected>Espèces</option>
                                <option value="Card">Carte</option>
                                <option value="Bank Transfer">Virement</option>
                            </select>
                        </div>
                    </div>

                    <!-- Payment & Discount -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Paiement Reçu</label>
                            <input type="number" 
                                   name="payment_received" 
                                   id="paymentReceived" 
                                   value="0.00" 
                                   step="0.01" 
                                   min="0" 
                                   class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Remise</label>
                            <input type="number" 
                                   name="discount" 
                                   id="discount" 
                                   value="0.00" 
                                   step="0.01" 
                                   min="0" 
                                   class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-2 mb-4 text-sm bg-purple-50 p-4 rounded-lg border-2 border-purple-200">
                        <div class="flex justify-between">
                            <span>Sous-total:</span>
                            <span id="subtotal" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Montant HT:</span>
                            <span id="amountExVAT" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span>TVA:</span>
                            <span id="vatAmount" class="font-semibold">0.00 AED</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-purple-600 pt-2 border-t-2 border-purple-300">
                            <span>Total:</span>
                            <span id="totalAmount">0.00 AED</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-purple-200">
                            <span>Solde dû:</span>
                            <span id="balanceDue" class="font-semibold text-red-600">0.00 AED</span>
                        </div>
                        <div class="flex justify-between text-green-600">
                            <span>Monnaie:</span>
                            <span id="changeDue" class="font-semibold">0.00 AED</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" 
                                onclick="window.location.href='{{ route('dashboard') }}'" 
                                class="bg-red-500 text-white py-3 rounded-lg hover:bg-red-600 transition font-semibold">
                            <i class="fas fa-times mr-1"></i>Annuler
                        </button>
                        <button type="submit" 
                                name="status" 
                                value="hold" 
                                class="bg-yellow-500 text-white py-3 rounded-lg hover:bg-yellow-600 transition font-semibold">
                            <i class="fas fa-pause mr-1"></i>En attente
                        </button>
                        <button type="submit" 
                                name="status" 
                                value="completed" 
                                class="bg-purple-600 text-white py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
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
        const rates = { 'Standard': 5.00, 'Reduced': 2.50, 'Zero': 0.00 };
        return rates[vatType] || 5.00;
    }

    function addInvoiceItem(productId = '', productName = '', rate = 0) {
        // Check if product already exists
        const existingItem = items.find(i => i.product_id === productId && productId !== '');
        
        if (existingItem) {
            // Increase quantity
            existingItem.quantity++;
        } else {
            // Add new item
            const item = {
                id: Date.now(),
                product_id: productId,
                product_name: productName,
                quantity: 1,
                rate: parseFloat(rate) || 0
            };
            items.push(item);
        }
        
        renderItems();
    }

    function renderItems() {
        const tbody = document.getElementById('invoiceItems');
        tbody.innerHTML = '';
        
        if (items.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-400">
                        <i class="fas fa-shopping-cart text-4xl mb-2 block"></i>
                        Cliquez sur un produit pour commencer
                    </td>
                </tr>
            `;
            calculateTotals();
            return;
        }
        
        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.className = 'border-b hover:bg-gray-50';
            row.innerHTML = `
                <td class="p-2">
                    <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                    <input type="text" name="items[${index}][product_name]" value="${item.product_name}" 
                        class="w-full border rounded px-2 py-1 text-sm" required
                        onchange="updateItemName(${item.id}, this.value)">
                </td>
                <td class="p-2">
                    <input type="number" name="items[${index}][quantity]" value="${item.quantity}" min="1" 
                        class="w-full border rounded px-2 py-1 text-sm text-center" required
                        onchange="updateItemQty(${item.id}, this.value)">
                </td>
                <td class="p-2">
                    <input type="number" name="items[${index}][rate]" value="${item.rate}" step="0.01" min="0" 
                        class="w-full border rounded px-2 py-1 text-sm text-center" required
                        onchange="updateItemRate(${item.id}, this.value)">
                </td>
                <td class="p-2 text-center font-semibold text-purple-600">${(item.quantity * item.rate).toFixed(2)}</td>
                <td class="p-2 text-center">
                    <button type="button" class="text-red-500 hover:text-red-700" onclick="deleteItem(${item.id})">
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
        let subtotal = items.reduce((sum, item) => sum + (item.quantity * item.rate), 0);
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

    function updateVisibleCount() {
        const visibleProducts = document.querySelectorAll('.product-btn:not([style*="display: none"])').length;
        document.getElementById('visibleCount').textContent = visibleProducts;
        
        const noResults = document.getElementById('noResults');
        if (noResults) {
            noResults.classList.toggle('hidden', visibleProducts > 0);
        }
    }

    // Add manual product
    document.getElementById('addProductBtn').addEventListener('click', () => {
        addInvoiceItem('', '', 0);
    });

    // Product buttons click
    document.querySelectorAll('.product-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            addInvoiceItem(btn.dataset.id, btn.dataset.name, btn.dataset.price);
            
            // Visual feedback
            btn.style.transform = 'scale(0.95)';
            setTimeout(() => {
                btn.style.transform = '';
            }, 100);
        });
    });

    // Event listeners
    document.getElementById('paymentReceived').addEventListener('input', calculateTotals);
    document.getElementById('discount').addEventListener('input', calculateTotals);
    document.getElementById('vatType').addEventListener('change', calculateTotals);

    // Category filter
    document.getElementById('categoryFilter').addEventListener('change', function() {
        const categoryId = this.value;
        document.querySelectorAll('.product-btn').forEach(product => {
            const shouldShow = categoryId === '' || product.dataset.category === categoryId;
            product.style.display = shouldShow ? 'block' : 'none';
        });
        updateVisibleCount();
    });

    // Product search
    document.getElementById('productSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('.product-btn').forEach(product => {
            const productName = product.dataset.name.toLowerCase();
            const shouldShow = productName.includes(searchTerm);
            product.style.display = shouldShow ? 'block' : 'none';
        });
        updateVisibleCount();
    });

    // Form validation
    document.getElementById('posForm').addEventListener('submit', function(e) {
        if (items.length === 0) {
            e.preventDefault();
            alert('⚠️ Veuillez ajouter au moins un produit à la facture');
            return false;
        }
    });

    // Initial setup
    renderItems();
    updateVisibleCount();
</script>
@endpush
@endsection