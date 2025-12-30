@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Bienvenue, {{ Auth::user()->name }} ! 👋
        </h1>
        <p class="text-gray-600">Voici un aperçu de votre système POS</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Sales -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Ventes Totales</p>
                    <h3 class="text-3xl font-bold mt-2">{{ number_format(\App\Models\Invoice::where('status', 'completed')->sum('total_amount'), 2) }}</h3>
                    <p class="text-blue-100 text-xs mt-1">AED</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                    <i class="fas fa-dollar-sign text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Invoices -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Factures</p>
                    <h3 class="text-3xl font-bold mt-2">{{ \App\Models\Invoice::count() }}</h3>
                    <p class="text-green-100 text-xs mt-1">Total</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                    <i class="fas fa-file-invoice text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Produits</p>
                    <h3 class="text-3xl font-bold mt-2">{{ \App\Models\Product::count() }}</h3>
                    <p class="text-purple-100 text-xs mt-1">Actifs: {{ \App\Models\Product::where('is_active', true)->count() }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                    <i class="fas fa-box text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Catégories</p>
                    <h3 class="text-3xl font-bold mt-2">{{ \App\Models\Category::count() }}</h3>
                    <p class="text-orange-100 text-xs mt-1">Actives: {{ \App\Models\Category::where('is_active', true)->count() }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                    <i class="fas fa-tags text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('pos.index') }}" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition group">
            <div class="flex items-center">
                <div class="bg-purple-100 rounded-full p-4 group-hover:bg-purple-200 transition">
                    <i class="fas fa-cash-register text-2xl text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800">Nouvelle Vente</h3>
                    <p class="text-gray-600 text-sm">Ouvrir le POS</p>
                </div>
            </div>
        </a>

        <a href="{{ route('products.create') }}" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition group">
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-full p-4 group-hover:bg-blue-200 transition">
                    <i class="fas fa-plus-circle text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800">Ajouter Produit</h3>
                    <p class="text-gray-600 text-sm">Nouveau produit</p>
                </div>
            </div>
        </a>

        <a href="{{ route('invoices.index') }}" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition group">
            <div class="flex items-center">
                <div class="bg-green-100 rounded-full p-4 group-hover:bg-green-200 transition">
                    <i class="fas fa-list text-2xl text-green-600"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800">Voir Factures</h3>
                    <p class="text-gray-600 text-sm">Historique</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Invoices -->
    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Factures Récentes</h2>
        </div>
        <div class="p-6">
            @php
                $recentInvoices = \App\Models\Invoice::latest()->take(5)->get();
            @endphp

            @if($recentInvoices->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>Aucune facture récente</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">N° Facture</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Client</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600">Montant</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600">Statut</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentInvoices as $invoice)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline font-semibold">
                                    {{ $invoice->invoice_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3">{{ $invoice->customer_name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($invoice->total_amount, 2) }} AED</td>
                            <td class="px-4 py-3 text-center">
                                @if($invoice->status == 'completed')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Complétée</span>
                                @elseif($invoice->status == 'hold')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">En attente</span>
                                @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">{{ ucfirst($invoice->status) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection