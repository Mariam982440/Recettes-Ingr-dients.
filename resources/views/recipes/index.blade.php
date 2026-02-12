<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Découvrir les Recettes') }}
            </h2>

            <!-- Barre de Recherche et Filtre -->
            <form action="{{ route('recipes.index') }}" method="GET" class="flex gap-2 mt-4 md:mt-0">
                <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}" 
                    class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                
                <select name="category" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                
                <x-secondary-button type="submit">Filtrer</x-secondary-button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($recipes->isEmpty())
                <p class="text-center text-gray-500">Aucune recette trouvée.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($recipes as $recipe)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                            <!-- Image -->
                            @if($recipe->image_path)
                                <img src="{{ asset('storage/' . $recipe->image_path) }}" class="h-48 w-full object-cover">
                            @else
                                <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400">Pas d'image</div>
                            @endif

                            <div class="p-6 flex-grow">
                                <span class="text-xs font-bold uppercase text-indigo-600">{{ $recipe->category->name }}</span>
                                <h3 class="text-lg font-bold mt-2">{{ $recipe->title }}</h3>
                                <p class="text-gray-600 text-sm mt-2 line-clamp-3">{{ $recipe->description }}</p>
                                
                                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                                    <span>Par : <strong>{{ $recipe->user->name }}</strong></span>
                                    <span>{{ $recipe->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>

                            <div class="p-4 bg-gray-50 border-t flex justify-between">
                                <a href="{{ route('recipes.show', $recipe->id) }}" class="text-indigo-600 font-semibold hover:underline">
                                    Voir la recette →
                                </a>
                                
                                <!-- Statistique bonus : Nombre de commentaires -->
                                <span class="text-gray-400 text-sm">💬 {{ $recipe->comments_count ?? 0 }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $recipes->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>