@extends('layouts.app')

@section('title', 'Modifier Produit')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('products.index') }}" class="hover:text-blue-200">
                <i class="fas fa-arrow-left"></i>
            </a>
            <span class="font-semibold">Produits</span>
        </div>
        <h1 class="text-lg font-bold">Modifier un Produit</h1>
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

    <!-- Formulaire -->
    <div class="p-6">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom du produit -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du Produit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name', $product->name) }}" 
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           required>
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        SKU (Code Produit)
                    </label>
                    <input type="text" 
                           name="sku" 
                           value="{{ old('sku', $product->sku) }}" 
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Prix -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Prix (AED) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="price" 
                           value="{{ old('price', $product->price) }}" 
                           step="0.01" 
                           min="0"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           required>
                </div>

                <!-- Catégorie -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catégorie <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" 
                            class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Sélectionnez une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Couleur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Couleur
                    </label>
                    <div class="flex gap-2">
                        <input type="color" 
                               name="color" 
                               value="{{ old('color', $product->color ?? '#3B82F6') }}" 
                               class="h-10 w-20 border rounded cursor-pointer">
                        <input type="text" 
                               id="colorText"
                               value="{{ old('color', $product->color ?? '#3B82F6') }}" 
                               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               readonly>
                    </div>
                </div>

                <!-- Statut actif -->
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm font-medium text-gray-700">Produit actif</span>
                    </label>
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea name="description" 
                          rows="4"
                          class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Boutons -->
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('products.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const colorInput = document.querySelector('input[type="color"]');
    const colorText = document.getElementById('colorText');

    colorInput.addEventListener('input', function() {
        colorText.value = this.value.toUpperCase();
    });
</script>
@endpush
@endsection