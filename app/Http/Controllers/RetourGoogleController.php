<?php

namespace App\Http\Controllers;

use App\Models\ConnexionGoogle;
use App\Support\FicheGoogle;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Retour de Google après le lien de la commande google:connect : enregistre l'accès à la fiche.
 */
class RetourGoogleController extends Controller
{
    public function __invoke(Request $request, FicheGoogle $ficheGoogle): Response
    {
        // L'état vient de la commande et ne sert qu'une fois : sans lui, n'importe qui relierait sa fiche.
        abort_unless(is_string($request->query('state')) && Cache::pull('connexion-google:'.$request->query('state')), 403);

        if (! is_string($request->query('code'))) {
            return $this->page('Google n’a pas donné l’accès : relancez php artisan google:connect.', 400);
        }

        try {
            $jetons = $ficheGoogle->echangerCode($request->query('code'));

            if (blank($jetons['refresh_token'] ?? null)) {
                return $this->page('Google n’a pas fourni de jeton d’actualisation : relancez php artisan google:connect.', 400);
            }

            $fiche = $ficheGoogle->trouverFiche($jetons['access_token']);
        } catch (Throwable $exception) {
            Log::error('Avis Google : connexion impossible.', ['erreur' => $exception->getMessage()]);

            return $this->page('Connexion impossible : '.$exception->getMessage(), 500);
        }

        ConnexionGoogle::query()->delete();
        ConnexionGoogle::create(['jeton_actualisation' => $jetons['refresh_token'], ...$fiche]);

        return $this->page("Fiche « {$fiche['nom_fiche']} » reliée. Lancez maintenant php artisan app:sync-google-reviews.");
    }

    private function page(string $message, int $statut = 200): Response
    {
        $html = '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="robots" content="noindex">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1"><title>Fiche Google</title></head>'
            .'<body style="font-family:sans-serif;max-width:36rem;margin:4rem auto;padding:0 1rem"><p>'.e($message).'</p></body></html>';

        return response($html, $statut)->header('X-Robots-Tag', 'noindex');
    }
}
