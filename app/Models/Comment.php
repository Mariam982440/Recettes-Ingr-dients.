<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Comment extends Model

{
    use HasFactory;

    // Autorise le remplissage du contenu et des IDs
    protected $fillable = ['user_id', 'recipe_id', 'content'];

    /**
     * Un commentaire appartient à un utilisateur (l'auteur).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un commentaire appartient à une recette.
     */
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}
