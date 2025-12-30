<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 20px;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                box-shadow: none !important;
            }
        }
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-4">
        <!-- Print Button -->
        <div class="no-print mb-4 flex justify-between">
            <button onclick="window.history.back()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </button>
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
        </div>

        <!-- Invoice Container -->
        <div class="print-container bg-white shadow-lg rounded-lg p-8">
            <!-- Header -->
            <div class="border-b-2 border-blue-600 pb-6 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-bold text-blue-600 mb-2">FACTURE</h1>
                        <p class="text-gray-600">N° {{ $invoice->invoice_number }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-2xl font-bold text-gray-800">Votre Entreprise</h2>
                        <p class="text-gray-600 text-sm mt-2">
                            123 Rue du Commerce<br>
                            Casablanca, Maroc<br>
                            Tél: +212 123 456 789<br>
                            Email: contact@entreprise.ma
                        </p>
                    </div>
                </div>
            </div>

            <!-- Client & Invoice Info -->
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2 uppercase">Facturé à:</h3>
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="font-semibold text-lg">{{ $invoice->customer_name ?? 'Client Non Spécifié' }}</p>
                        @if($invoice->customer)
                        <p class="text-gray-600 text-sm mt-1">{{ $invoice->customer->email }}</p>
                        <p class="text-gray-600 text-sm">{{ $invoice->customer->phone }}</p>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2 uppercase">Informations Facture:</h3>
                    <div class="bg-gray-50 p-4 rounded">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Date:</span>
                            <span class="font-semibold">{{ $invoice->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Heure:</span>
                            <span class="font-semibold">{{ $invoice->created_at->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Employé:</span>
                            <span class="font-semibold">{{ $invoice->employee_name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Paiement:</span>
                            <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-8">
                <table class="w-full">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="px-4 py-3 text-left font-semibold">PRODUIT</th>
                            <th class="px-4 py-3 text-center font-semibold w-24">QTÉ</th>
                            <th class="px-4 py-3 text-right font-semibold w-32">PRIX UNIT.</th>
                            <th class="px-4 py-3 text-right font-semibold w-32">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">{{ $item->product_name }}</p>
                                @if($item->product && $item->product->sku)
                                <p class="text-xs text-gray-500">SKU: {{ $item->product->sku }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($item->rate, 2) }} AED</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($item->total, 2) }} AED</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals Section -->
            <div class="flex justify-end mb-8">
                <div class="w-80">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="flex justify-between mb-3 text-gray-700">
                            <span>Sous-total:</span>
                            <span class="font-semibold">{{ number_format($invoice->subtotal, 2) }} AED</span>
                        </div>
                        
                        @if($invoice->discount > 0)
                        <div class="flex justify-between mb-3 text-red-600">
                            <span>Remise:</span>
                            <span class="font-semibold">-{{ number_format($invoice->discount, 2) }} AED</span>
                        </div>
                        @endif

                        <div class="flex justify-between mb-3 text-gray-700">
                            <span>Montant HT:</span>
                            <span class="font-semibold">{{ number_format($invoice->amount_ex_vat, 2) }} AED</span>
                        </div>

                        <div class="flex justify-between mb-3 text-gray-700">
                            <span>TVA ({{ number_format($invoice->vat_rate, 2) }}%):</span>
                            <span class="font-semibold">{{ number_format($invoice->vat_amount, 2) }} AED</span>
                        </div>

                        <div class="border-t-2 border-blue-600 pt-3 mt-3">
                            <div class="flex justify-between text-xl">
                                <span class="font-bold text-blue-600">TOTAL TTC:</span>
                                <span class="font-bold text-blue-600">{{ number_format($invoice->total_amount, 2) }} AED</span>
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <div class="mt-4 pt-4 border-t border-gray-300">
                            <div class="flex justify-between mb-2 text-sm text-gray-700">
                                <span>Paiement reçu:</span>
                                <span class="font-semibold">{{ number_format($invoice->payment_received, 2) }} AED</span>
                            </div>
                            
                            @if($invoice->balance_due > 0)
                            <div class="flex justify-between mb-2 text-sm text-red-600">
                                <span>Solde dû:</span>
                                <span class="font-semibold">{{ number_format($invoice->balance_due, 2) }} AED</span>
                            </div>
                            @endif

                            @if($invoice->change_due > 0)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Monnaie rendue:</span>
                                <span class="font-semibold">{{ number_format($invoice->change_due, 2) }} AED</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="mb-6 text-center">
                @if($invoice->status == 'completed')
                <div class="inline-block bg-green-100 text-green-800 px-6 py-2 rounded-full font-semibold">
                    <i class="fas fa-check-circle mr-2"></i>FACTURE PAYÉE
                </div>
                @elseif($invoice->status == 'hold')
                <div class="inline-block bg-yellow-100 text-yellow-800 px-6 py-2 rounded-full font-semibold">
                    <i class="fas fa-pause-circle mr-2"></i>EN ATTENTE
                </div>
                @elseif($invoice->status == 'cancelled')
                <div class="inline-block bg-red-100 text-red-800 px-6 py-2 rounded-full font-semibold">
                    <i class="fas fa-times-circle mr-2"></i>ANNULÉE
                </div>
                @else
                <div class="inline-block bg-gray-100 text-gray-800 px-6 py-2 rounded-full font-semibold">
                    <i class="fas fa-file mr-2"></i>BROUILLON
                </div>
                @endif
            </div>

            <!-- Footer Notes -->
            <div class="border-t-2 border-gray-200 pt-6">
                <div class="text-center text-gray-600 text-sm">
                    <p class="mb-2">
                        <strong>Conditions de paiement:</strong> Paiement dû à réception
                    </p>
                    <p class="mb-2">
                        Merci pour votre confiance !
                    </p>
                    <p class="text-xs text-gray-500 mt-4">
                        Cette facture est générée électroniquement et ne nécessite pas de signature.
                    </p>
                </div>
            </div>

            <!-- QR Code or Barcode (Optional) -->
            <div class="mt-6 text-center">
                <div class="inline-block border-2 border-gray-300 p-4 rounded">
                    <div class="text-xs text-gray-500 mb-2">Numéro de facture</div>
                    <div class="font-mono font-bold text-lg">{{ $invoice->invoice_number }}</div>
                </div>
            </div>
        </div>

        <!-- Print Info (Only visible on screen) -->
        <div class="no-print mt-4 text-center text-gray-600 text-sm">
            <p>Utilisez Ctrl+P (Windows) ou Cmd+P (Mac) pour imprimer cette facture</p>
        </div>
    </div>

    <script>
        // Auto-print option (uncomment if you want automatic print dialog)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>