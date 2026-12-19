<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Accès à la fiche Google (une seule ligne) : jeton d'actualisation chiffré et chemin de la fiche
 * (accounts/…/locations/…), enregistrés par la commande google:connect.
 */
class ConnexionGoogle extends Model
{
    protected $table = 'connexion_google';

    protected $fillable = ['jeton_actualisation', 'fiche', 'nom_fiche'];

    protected $hidden = ['jeton_actualisation'];

    protected function casts(): array
    {
        return ['jeton_actualisation' => 'encrypted'];
    }

    public static function actuelle(): ?self
    {
        return static::latest('id')->first();
    }
}
