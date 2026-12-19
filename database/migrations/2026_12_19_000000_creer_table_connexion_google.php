<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Accès à la fiche Google, enregistré par la commande avis:connecter (une seule ligne).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('connexion_google', function (Blueprint $table) {
            $table->id();
            $table->text('jeton_actualisation');
            $table->string('fiche');
            $table->string('nom_fiche')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connexion_google');
    }
};
