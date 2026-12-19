<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tous les avis Google sont désormais affichés : le choix de l'espace de gestion disparaît.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('avis_google', function (Blueprint $table) {
            $table->dropColumn('affiche');
        });
    }

    public function down(): void
    {
        Schema::table('avis_google', function (Blueprint $table) {
            $table->boolean('affiche')->default(false);
        });
    }
};
