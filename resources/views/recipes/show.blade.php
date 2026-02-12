<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $recipe->title }}
            </h2>
            <a href="{{ route('recipes.index') }}" class="text-gray-500 hover:underline">← Retour aux recettes</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                
                <!-- Image de couverture -->
                @if($recipe->image_path)
                    <img src="{{ asset('storage/' . $recipe->image_path) }}" class="w-full h-96 object-cover">
                @endif

                <div class="p-8">
                    <!-- Meta infos -->
                    <div class="flex items-center gap-4 mb-6">
                        <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            {{ $recipe->category->name }}
                        </span>
                        <span class="text-gray-500 text-sm">Par <strong>{{ $recipe->user->name }}</strong></span>
                        <span class="text-gray-400 text-sm">Publié le {{ $recipe->created_at->format('d/m/Y') }}</span>
                    </div>

                    <!-- Description -->
                    <p class="text-lg text-gray-700 mb-8 italic">
                        "{{ $recipe->description }}"
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                        <!-- Colonne Ingrédients -->
                        <div class="md:col-span-1 bg-gray-50 p-6 rounded-xl">
                            <h3 class="text-xl font-bold mb-4 flex items-center">
                                🥗 Ingrédients
                            </h3>
                            <ul class="space-y-2 text-gray-700">
                                @foreach(explode("\n", $recipe->ingredients) as $ingredient)
                                    @if(trim($ingredient))
                                        <li class="border-b border-gray-200 pb-2">• {{ $ingredient }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>

                        <!-- Colonne Préparation -->
                        <div class="md:col-span-2">
                            <h3 class="text-xl font-bold mb-4 flex items-center">
                                👨‍🍳 Étapes de préparation
                            </h3>
                            <div class="prose max-w-none text-gray-700 whitespace-pre-line">
                                {{ $recipe->steps }}
                            </div>
                        </div>
                    </div>

                    <hr class="my-12">

                    <!-- Section Commentaires (User Story) -->
                    <section>
                        <h3 class="text-2xl font-bold mb-6">Commentaires ({{ $recipe->comments->count() }})</h3>

                        @auth
                            <!-- Formulaire pour ajouter un commentaire -->
                            <form action="{{ route('comments.store', $recipe->id) }}" method="POST" class="mb-8">
                                @csrf
                                <textarea name="content" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" placeholder="Votre avis ou une question..."></textarea>
                                <x-primary-button class="mt-2">Publier mon commentaire</x-primary-button>
                            </form>
                        @else
                            <p class="mb-8 text-gray-500 italic">Connectez-vous pour laisser un commentaire.</p>
                        @endauth

                        <!-- Liste des commentaires -->
                        <div class="space-y-6">
                            @forelse($recipe->comments as $comment)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold text-indigo-600">{{ $comment->user->name }}</span>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700">{{ $comment->content }}</p>
                                </div>
                            @empty
                                <p class="text-gray-400 text-center">Soyez le premier à commenter cette recette !</p>
                            @endforelse
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>