<?php

namespace App\Console\Commands;

use App\Models\AvisGoogle;
use App\Models\NoteGoogle;
use App\Support\FicheGoogle;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Note globale, nombre d'avis et tous les avis de la fiche Google, comme sur les autres sites.
 *
 * Lancée chaque matin (routes/console.php). Sans nouvel avis, une seule requête suffit ; --force
 * relit tout. Tous les avis sont affichés sur l'accueil. Un avis supprimé sur Google ne l'est ici
 * que si la liste reçue est complète. En cas d'échec, rien n'est effacé et l'erreur va au journal.
 */
class ActualiserAvisGoogle extends Command
{
    protected $signature = 'app:sync-google-reviews {--force : Relit tous les avis même sans nouvel avis}';

    protected $description = 'Synchronise la note et tous les avis de la fiche Google';

    public function handle(FicheGoogle $ficheGoogle): int
    {
        if (! FicheGoogle::actif()) {
            $this->warn('Fiche Google non reliée (GOOGLE_BUSINESS_* dans le .env, puis php artisan google:connect).');

            return self::SUCCESS;
        }

        try {
            $resume = $ficheGoogle->resume();
            NoteGoogle::upsert([['id' => 1, 'note' => $resume['note'], 'nombre_avis' => $resume['nombre']]], ['id'], ['note', 'nombre_avis']);
            $this->line(sprintf('Note : %s/5, %d avis.', $resume['note'] === null ? '—' : number_format($resume['note'], 1, ',', ''), $resume['nombre']));

            if (! $this->option('force') && $resume['nombre'] === AvisGoogle::count()) {
                $this->info('Aucun nouvel avis.');

                return self::SUCCESS;
            }

            $lecture = $ficheGoogle->lire();
            $avis = collect($lecture['avis']);
        } catch (Throwable $exception) {
            Log::error('Avis Google : synchronisation impossible.', ['erreur' => $exception->getMessage()]);
            $this->error("Échec : {$exception->getMessage()}");

            return self::FAILURE;
        }

        if ($avis->isEmpty() && $resume['nombre'] > 0) {
            Log::error('Avis Google : la fiche annonce des avis, mais Google n’en a renvoyé aucun.', [...$resume, 'champs' => $lecture['champs']]);
            $this->error("Google annonce {$resume['nombre']} avis mais n’en renvoie aucun (champs reçus : ".implode(', ', $lecture['champs']).') : rien n’a été modifié.');

            return self::FAILURE;
        }

        AvisGoogle::upsert($avis->values()->all(), ['identifiant'], ['auteur', 'note', 'texte', 'publie_le']);

        // Purge seulement sur une liste complète : sinon on supprimerait des avis toujours en ligne.
        $retires = $avis->count() >= $resume['nombre']
            ? AvisGoogle::whereNotIn('identifiant', $avis->pluck('identifiant'))->delete()
            : 0;

        $this->info("{$avis->count()} avis synchronisés, {$retires} retirés.");

        return self::SUCCESS;
    }
}
