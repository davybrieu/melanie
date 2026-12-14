<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Le nom des fichiers d'une photo reprend désormais tout son texte alternatif (125 caractères au
 * plus), avec des tirets, sans être coupé à 60 caractères : la colonne passe de 80 à 160.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->string('nom', 160)->change();
        });
    }

    public function down(): void
    {
        // Rien à réduire : des noms de plus de 80 caractères peuvent déjà exister.
    }
};
