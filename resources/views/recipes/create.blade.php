<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Publier une nouvelle recette') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Formulaire -->
                <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf <!-- Sécurité obligatoire dans Laravel -->

                    <!-- Titre -->
                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Titre de la recette')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" required />
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <x-input-label for="category_id" :value="__('Catégorie')" />
                        <select name="category_id" id="category_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Description courte')" />
                        <textarea name="description" id="description" rows="2" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"></textarea>
                    </div>

                    <!-- Ingrédients -->
                    <div class="mb-4">
                        <x-input-label for="ingredients" :value="__('Ingrédients (un par ligne)')" />
                        <textarea name="ingredients" id="ingredients" rows="4" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" placeholder="Ex: 200g de farine..."></textarea>
                    </div>

                    <!-- Étapes -->
                    <div class="mb-4">
                        <x-input-label for="steps" :value="__('Étapes de préparation')" />
                        <textarea name="steps" id="steps" rows="6" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"></textarea>
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <x-input-label for="image" :value="__('Image du plat')" />
                        <input type="file" name="image" id="image" class="block mt-1 w-full" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button class="ml-3">
                            {{ __('Publier la recette') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>