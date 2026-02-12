<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller {

    public function index(Request $request)
    {
        $query = Recipe::with(['user', 'category']); // Eager loading pour éviter de ralentir la DB

        // Recherche par mot-clé (User Story)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filtrage par catégorie (User Story)
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $recipes = $query->latest()->paginate(12); // 12 par page
        $categories = \App\Models\Category::all();

        return view('recipes.index', compact('recipes', 'categories'));
    }
    public function show(Recipe $recipe)
    {
        // On charge les relations pour afficher le nom de l'auteur et la catégorie
        // On charge aussi les commentaires et les utilisateurs qui les ont écrits
        $recipe->load(['user', 'category', 'comments.user']);

        return view('recipes.show', compact('recipe'));
    }
    public function create() {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'steps' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);
    
        $path = $request->file('image') ? $request->file('image')->store('recipes', 'public') : null;

        Recipe::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'ingredients' => $request->ingredients,
            'steps' => $request->steps,
            'image_path' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'Recette publiée !');
    }

    // Afficher le formulaire de modification
    public function edit(Recipe $recipe)
    {
        // Vérification de sécurité
        if ($recipe->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        $categories = \App\Models\Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    // Enregistrer les modifications
public function update(Request $request, Recipe $recipe)
{
    // 1. Validation
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required',
        'ingredients' => 'required',
        'steps' => 'required',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|max:2048',
    ]);

    // 2. Gestion de l'image (si une nouvelle image est téléchargée)
    if ($request->hasFile('image')) {
        $data['image_path'] = $request->file('image')->store('recipes', 'public');
    }

    // 3. Mise à jour
    $recipe->update($data);

    return redirect()->route('dashboard')->with('success', 'Recette mise à jour !');
}

    public function destroy(Recipe $recipe)
    {
        if ($recipe->user_id !== Auth::id()) {
            abort(403);
        }

        $recipe->delete();

        return redirect()->route('dashboard')->with('success', 'Recette supprimée');
    }
}
