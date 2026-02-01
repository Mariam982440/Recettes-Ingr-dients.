<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'ingredients',
        'steps',
        'image_path',
        'is_recipe_of_the_day',
    ];

    /**
     * Une recette appartient à un utilisateur (Auteur).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une recette appartient à une catégorie.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function comments()
    {
        // Une recette possède plusieurs commentaires
        return $this->hasMany(Comment::class);
    }
}
