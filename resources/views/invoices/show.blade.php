@extends('layouts.app')

@section('title', 'Détails Facture')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg">
        <!-- Header -->
        <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="{{ route('invoices.index') }}" class="hover:text-blue-200">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-lg font-bold">Facture {{ $invoice->invoice_number }}</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('invoices.print', $invoice) }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-print mr-2"></i>Imprimer
                </a>
            </div>
        </div>

        <!-- Invoice Content -->
        <div class="p-6">
            <!-- Info Header -->
            <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Informations Client</h3>
                    <p class="text-gray-600">
                        <strong>Client:</strong> {{ $invoice->customer_name ?? 'N/A' }}
                    </p>
                    <p class="text-gray-600">
                        <strong>Employé:</strong> {{ $invoice->employee_name ?? 'N/A' }}
                    </p>
                </div>
                <div class="text-right">
                    <h3 class="font-semibold text-gray-700 mb-2">Détails Facture</h3>
                    <p class="text-gray-600">
                        <strong>Date:</strong> {{ $invoice->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="text-gray-600">
                        <strong>Méthode de paiement:</strong> {{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}
                    </p>
                    <p class="text-gray-600">
                        <strong>Statut:</strong> 
                        @if($invoice->status == 'completed')
                        <span class="text-green-600 font-semibold">Complétée</span>
                        @elseif($invoice->status == 'hold')
                        <span class="text-yellow-600 font-semibold">En attente</span>
                        @else
                        <span class="text-red-600 font-semibold">{{ ucfirst($invoice->status) }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-3">Articles</h3>
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Produit</th>
                            <th class="px-4 py-2 text-center">Quantité</th>
                            <th class="px-4 py-2 text-right">Prix Unitaire</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $item->product_name }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($item->rate, 2) }} AED</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($item->total, 2) }} AED</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex justify-end">
                    <div class="w-64 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total:</span>
                            <span class="font-semibold">{{ number_format($invoice->subtotal, 2) }} AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Remise:</span>
                            <span class="font-semibold text-red-600">-{{ number_format($invoice->discount, 2) }} AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Montant HT:</span>
                            <span class="font-semibold">{{ number_format($invoice->amount_ex_vat, 2) }} AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">TVA ({{ $invoice->vat_rate }}%):</span>
                            <span class="font-semibold">{{ number_format($invoice->vat_amount, 2) }} AED</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t-2 border-blue-600 text-lg">
                            <span class="font-bold text-blue-600">Total:</span>
                            <span class="font-bold text-blue-600">{{ number_format($invoice->total_amount, 2) }} AED</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Paiement reçu:</span>
                            <span class="font-semibold">{{ number_format($invoice->payment_received, 2) }} AED</span>
                        </div>
                        @if($invoice->balance_due > 0)
                        <div class="flex justify-between text-red-600">
                            <span>Solde dû:</span>
                            <span class="font-semibold">{{ number_format($invoice->balance_due, 2) }} AED</span>
                        </div>
                        @endif
                        @if($invoice->change_due > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Monnaie rendue:</span>
                            <span class="font-semibold">{{ number_format($invoice->change_due, 2) }} AED</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection