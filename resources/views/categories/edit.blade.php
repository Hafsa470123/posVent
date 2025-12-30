@extends('layouts.app')

@section('title', 'Modifier Catégorie')

@section('content')
<div class="bg-white rounded-lg shadow-lg">
    <!-- Header -->
    <div class="bg-green-600 text-white p-4 rounded-t-lg flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('categories.index') }}" class="hover:text-green-200">
                <i class="fas fa-arrow-left"></i>
            </a>
            <span class="font-semibold">Catégories</span>
        </div>
        <h1 class="text-lg font-bold">Modifier une Catégorie</h1>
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
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="max-w-2xl mx-auto">
                <!-- Nom de la catégorie -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom de la Catégorie <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name', $category->name) }}" 
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" 
                           required>
                </div>

                <!-- Slug -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Slug (URL)
                    </label>
                    <input type="text" 
                           name="slug" 
                           value="{{ old('slug', $category->slug) }}" 
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" 
                              rows="4"
                              class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('description', $category->description) }}</textarea>
                </div>

                <!-- Statut actif -->
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}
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
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection