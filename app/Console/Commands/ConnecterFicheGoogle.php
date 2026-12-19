<?php

namespace App\Console\Commands;

use App\Support\FicheGoogle;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Donne le lien qui autorise le site à lire les avis de la fiche Google. À ouvrir avec le compte
 * Google propriétaire de la fiche : au retour, l'accès est enregistré dans la base.
 */
class ConnecterFicheGoogle extends Command
{
    protected $signature = 'avis:connecter';

    protected $description = 'Relie le site à la fiche Google pour lire tous ses avis';

    public function handle(FicheGoogle $ficheGoogle): int
    {
        if (blank(config('services.google_business.client_id')) || blank(config('services.google_business.client_secret'))) {
            $this->error('GOOGLE_BUSINESS_CLIENT_ID et GOOGLE_BUSINESS_CLIENT_SECRET manquent dans le .env.');

            return self::FAILURE;
        }

        $etat = Str::random(40);
        Cache::put("connexion-google:{$etat}", true, now()->addMinutes(15));

        $this->line('Adresse de retour à autoriser dans le client OAuth : '.FicheGoogle::adresseDeRetour());
        $this->newLine();
        $this->info('Ouvrez ce lien dans les 15 minutes, avec le compte Google de la fiche :');
        $this->line($ficheGoogle->lienAutorisation($etat));

        return self::SUCCESS;
    }
}
