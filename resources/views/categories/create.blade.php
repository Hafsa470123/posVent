<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une Catégorie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        <!-- Header -->
        <div class="bg-green-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="{{ route('categories.index') }}" class="hover:text-green-200">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <span class="font-semibold">Catégories</span>
            </div>
            <h1 class="text-lg font-bold">Créer une Catégorie</h1>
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
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="max-w-2xl mx-auto">
                    <!-- Nom de la catégorie -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom de la Catégorie <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name') }}" 
                               class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" 
                               placeholder="Ex: Électronique, Vêtements, Alimentation..."
                               required>
                        <p class="text-xs text-gray-500 mt-1">Le slug sera généré automatiquement à partir du nom</p>
                    </div>

                    <!-- Slug (optionnel) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Slug (URL)
                        </label>
                        <input type="text" 
                               name="slug" 
                               value="{{ old('slug') }}" 
                               class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" 
                               placeholder="Ex: electronique (auto-généré si vide)">
                        <p class="text-xs text-gray-500 mt-1">Laissez vide pour générer automatiquement. Format: lettres minuscules et tirets</p>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" 
                                  rows="4"
                                  class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" 
                                  placeholder="Description de la catégorie...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Statut actif -->
                    <div class="mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500">
                            <span class="ml-3">
                                <span class="text-sm font-medium text-gray-700">Catégorie active</span>
                                <span class="block text-xs text-gray-500">Les catégories actives apparaissent dans le POS</span>
                            </span>
                        </label>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('categories.index') }}" 
                           class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-save mr-2"></i>Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-générer le slug à partir du nom
        const nameInput = document.querySelector('input[name="name"]');
        const slugInput = document.querySelector('input[name="slug"]');
        
        nameInput.addEventListener('input', function() {
            if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugInput.value = slug;
                slugInput.dataset.autoGenerated = 'true';
            }
        });

        slugInput.addEventListener('input', function() {
            if (this.value) {
                this.dataset.autoGenerated = 'false';
            }
        });
    </script>
</body>
</html>