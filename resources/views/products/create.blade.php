<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Produit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        <!-- Header -->
        <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="{{ route('products.index') }}" class="hover:text-blue-200">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <span class="font-semibold">Produits</span>
            </div>
            <h1 class="text-lg font-bold">Créer un Produit</h1>
            <div class="w-6"></div>
        </div>

        <!-- Messages d'erreur -->
        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mt-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Formulaire -->
        <div class="bg-white rounded-b-lg shadow-lg p-6">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom du produit -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom du Produit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name_input" 
                               value="{{ old('name') }}" 
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Ex: Laptop Dell XPS"
                               required>
                    </div>

                    <!-- SKU -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            SKU (Code Produit)
                        </label>
                        <input type="text" 
                               name="sku_input" 
                               value="{{ old('sku') }}" 
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Ex: LAP-DELL-001 (auto-généré si vide)">
                    </div>

                    <!-- Prix -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Prix (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="price_input" 
                               value="{{ old('price') }}" 
                               step="0.01" 
                               min="0"
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Ex: 2500.00"
                               required>
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id__input" 
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                            <option value="">Sélectionnez une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                   name="color_input" 
                                   value="{{ old('color', '#3B82F6') }}" 
                                   class="h-10 w-20 border rounded cursor-pointer">
                            <input type="text" 
                                   id="colorText"
                                   value="{{ old('color', '#3B82F6') }}" 
                                   class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="#3B82F6"
                                   readonly>
                        </div>
                    </div>

                    <!-- Statut actif -->
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="is_active_input" 
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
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
                    <textarea name="description_input" 
                              rows="4"
                              class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                              placeholder="Description détaillée du produit...">{{ old('description') }}</textarea>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('products.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Synchroniser le sélecteur de couleur avec le champ texte
        const colorInput = document.querySelector('input[type="color"]');
        const colorText = document.getElementById('colorText');

        colorInput.addEventListener('input', function() {
            colorText.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>