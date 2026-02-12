<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Autorise le remplissage du nom (pour le Seeder par exemple)
    protected $fillable = ['name'];

    /**
     * Une catégorie possède plusieurs recettes.
     * Cela permet de faire : $category->recipes
     */
    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}
