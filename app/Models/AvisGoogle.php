<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Un avis de la fiche Google, actualisé chaque jour par la commande app:sync-google-reviews ; son texte
 * est vide pour une note sans commentaire. Il n'est affiché sur le site que si `affiche` est vrai
 * (choix de l'espace de gestion). De l'auteur, seuls le prénom et l'initiale du nom sont gardés.
 */
class AvisGoogle extends Model
{
    protected $table = 'avis_google';

    protected $fillable = ['identifiant', 'auteur', 'note', 'texte', 'publie_le', 'affiche'];

    protected function casts(): array
    {
        return [
            'note' => 'integer',
            'publie_le' => 'datetime',
            'affiche' => 'boolean',
        ];
    }

    public function scopeAffiches(Builder $requete): void
    {
        $requete->where('affiche', true);
    }

    /** Ordre de l'accueil : les mieux notés, avec un texte d'abord, puis les plus récents. */
    public function scopeOrdreDuSite(Builder $requete): void
    {
        $requete->orderByDesc('note')->orderByRaw("texte = ''")->orderByDesc('publie_le');
    }
}
