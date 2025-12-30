@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
        <h1 class="text-2xl font-bold">
            <i class="fas fa-box mr-2"></i>Produits
        </h1>
        <a href="{{ route('products.create') }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <i class="fas fa-plus mr-2"></i>Nouveau Produit
        </a>
    </div>

    <!-- Filters -->
    <div class="p-4 bg-gray-50 border-b">
        <div class="flex gap-4">
            <select class="border rounded-lg px-4 py-2" id="categoryFilter">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <input type="text" placeholder="Rechercher un produit..." class="flex-1 border rounded-lg px-4 py-2" id="searchProduct">
        </div>
    </div>

    <!-- Table -->
    <div class="p-6">
        @if($products->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <i class="fas fa-box-open text-6xl mb-4"></i>
            <p class="text-xl">Aucun produit disponible</p>
            <a href="{{ route('products.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                Créer le premier produit
            </a>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">SKU</th>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-left">Catégorie</th>
                        <th class="px-4 py-3 text-right">Prix (AED)</th>
                        <th class="px-4 py-3 text-center">Couleur</th>
                        <th class="px-4 py-3 text-center">Statut</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->sku }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $product->name }}</td>
                        <td class="px-4 py-3">
                            @if($product->category)
                            <span class="bg-gray-100 px-2 py-1 rounded text-sm">
                                {{ $product->category->name }}
                            </span>
                            @else
                            <span class="text-gray-400 text-sm">Non catégorisé</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center">
                                <div class="w-8 h-8 rounded-full border-2 border-gray-300" 
                                     style="background-color: {{ $product->color ?? '#3B82F6' }}">
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($product->is_active)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-check-circle mr-1"></i>Actif
                            </span>
                            @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-times-circle mr-1"></i>Inactif
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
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