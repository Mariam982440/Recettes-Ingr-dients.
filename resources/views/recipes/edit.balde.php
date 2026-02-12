<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la recette : ') }} {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('recipes.update', $recipe->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- Indispensable pour la modification --}}
                    
                    <!-- Titre -->
                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Titre')" />
                        <x-text-input name="title" value="{{ old('title', $recipe->title) }}" class="block mt-1 w-full" required />
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <x-input-label for="category_id" :value="__('Catégorie')" />
                        <select name="category_id" id="category_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea name="description" id="description" rows="2" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                        {{ old('description', $recipe->description) }}</textarea>
                    </div>

                    <!-- Ingrédients -->
                    <div class="mb-4">
                        <x-input-label for="ingredients" :value="__('Ingrédients')" />
                        <textarea name="ingredients" id="ingredients" rows="4" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                        {{ old('ingredients', $recipe->ingredients) }}</textarea>
                    </div>

                    <!-- Étapes -->
                    <div class="mb-4">
                        <x-input-label for="steps" :value="__('Étapes')" />
                        <textarea name="steps" id="steps" rows="6" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                        {{ old('steps', $recipe->steps) }}</textarea>
                    </div>

                    <!-- Image actuelle -->
                    <div class="mb-4">
                        <x-input-label :value="__('Image actuelle')" />
                        @if($recipe->image_path)
                            <img src="{{ asset('storage/' . $recipe->image_path) }}" alt="Image" class="w-32 h-32 object-cover my-2 rounded">
                        @else
                            <p class="text-sm text-gray-500">Aucune image</p>
                        @endif
                        
                        <x-input-label for="image" :value="__('Remplacer l\'image (optionnel)')" />
                        <input type="file" name="image" id="image" class="block mt-1 w-full" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('dashboard') }}" class="mr-4 text-gray-600">Annuler</a>
                        <x-primary-button>
                            {{ __('Enregistrer les modifications') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>