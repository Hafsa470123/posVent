@extends('layouts.app')

@section('title', 'Factures')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
        <h1 class="text-2xl font-bold">
            <i class="fas fa-file-invoice mr-2"></i>Factures
        </h1>
        <a href="{{ route('invoices.create') }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <i class="fas fa-plus mr-2"></i>Nouvelle Facture
        </a>
    </div>

    <!-- Filters -->
    <div class="p-4 bg-gray-50 border-b">
        <div class="flex gap-4">
            <a href="{{ route('invoices.index') }}" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
                Toutes
            </a>
            <a href="{{ route('invoices.completed') }}" class="px-4 py-2 rounded-lg hover:bg-gray-200">
                Complétées
            </a>
            <a href="{{ route('invoices.on-hold') }}" class="px-4 py-2 rounded-lg hover:bg-gray-200">
                En attente
            </a>
            <a href="{{ route('invoices.cancelled') }}" class="px-4 py-2 rounded-lg hover:bg-gray-200">
                Annulées
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="p-6">
        @if($invoices->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <i class="fas fa-file-invoice text-6xl mb-4"></i>
            <p class="text-xl">Aucune facture disponible</p>
            <a href="{{ route('invoices.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                Créer la première facture
            </a>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">N° Facture</th>
                        <th class="px-4 py-3 text-left">Client</th>
                        <th class="px-4 py-3 text-left">Employé</th>
                        <th class="px-4 py-3 text-right">Montant Total</th>
                        <th class="px-4 py-3 text-center">Statut</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-blue-600">
                            {{ $invoice->invoice_number }}
                        </td>
                        <td class="px-4 py-3">{{ $invoice->customer_name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $invoice->employee_name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">
                            {{ number_format($invoice->total_amount, 2) }} AED
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($invoice->status == 'completed')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-check-circle mr-1"></i>Complétée
                            </span>
                            @elseif($invoice->status == 'hold')
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-pause-circle mr-1"></i>En attente
                            </span>
                            @elseif($invoice->status == 'draft')
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-edit mr-1"></i>Brouillon
                            </span>
                            @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-times-circle mr-1"></i>Annulée
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $invoice->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('invoices.print', $invoice) }}" class="text-green-600 hover:text-green-800" title="Imprimer">
                                    <i class="fas fa-print"></i>
                                </a>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection