<?php

use App\Models\Photo;
use App\Support\Photos;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

/**
 * Plan SEO de décembre 2026 : les textes alternatifs trop vagues de quatre photos de l'accueil
 * sont remplacés par des textes descriptifs et localisés. La photo est retrouvée par son ancien
 * texte, comparé sans accents, tirets ni majuscules (« Adorable nouveau ne » = « Adorable
 * nouveau-né ») ; le nom de ses fichiers WebP suit, comme dans l'espace de gestion. Une photo
 * dont Mélanie a déjà changé le texte n'est pas touchée.
 */
return new class extends Migration
{
    private const TEXTES = [
        'Adorable nouveau ne' => 'Séance photo nouveau-né à domicile près de Dijon et Chenôve',
        'Parent nouveau ne' => 'Parents avec leur bébé lors d’une séance photo naissance à Dijon',
        'À trois bientôt' => 'Séance photo grossesse en extérieur au Plateau de Chenôve près de Dijon',
        'Petit pieds d’amour' => 'Détail des pieds d’un nouveau-né photographié par Mélanie Photographie à Dijon',
    ];

    public function up(): void
    {
        $photos = app(Photos::class);
        $nouveaux = collect(self::TEXTES)->mapWithKeys(fn ($nouveau, $ancien) => [Str::slug($ancien) => $nouveau]);

        Photo::query()->each(function (Photo $photo) use ($photos, $nouveaux) {
            $nouveau = $nouveaux->get(Str::slug($photo->alt));

            if ($nouveau !== null) {
                $photos->modifierAlt($photo, $nouveau);
            }
        });
    }

    public function down(): void
    {
        // Rien à remettre : les anciens textes étaient moins descriptifs.
    }
};
