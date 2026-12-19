<?php

namespace App\Support;

use App\Models\ConnexionGoogle;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Fiche Google de Mélanie, lue par la Business Profile API : note globale, nombre d'avis et avis.
 *
 * L'accès passe par OAuth, avec le compte propriétaire de la fiche : identifiant et secret du
 * client OAuth dans le .env, jeton d'actualisation et chemin de la fiche dans la base, enregistrés
 * par la commande google:connect (portée business.manage). La fiche y est retrouvée parmi celles
 * du compte par son Place ID (config/site.php).
 */
class FicheGoogle
{
    private const ETOILES = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

    /** @var array{0: string, 1: string} */
    private array $acces;

    private const PORTEE = 'https://www.googleapis.com/auth/business.manage';

    public static function actif(): bool
    {
        return filled(config('services.google_business.client_id'))
            && filled(config('services.google_business.client_secret'))
            && (ConnexionGoogle::actuelle() !== null || filled(config('services.google_business.refresh_token')));
    }

    public static function adresseDeRetour(): string
    {
        return rtrim(config('app.url'), '/').'/google/oauth/callback';
    }

    /** Lien d'autorisation Google ; « consent » force la remise d'un jeton d'actualisation. */
    public function lienAutorisation(string $etat): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google_business.client_id'),
            'redirect_uri' => self::adresseDeRetour(),
            'response_type' => 'code',
            'scope' => self::PORTEE,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $etat,
        ]);
    }

    /** @return array<string, mixed> jetons d'accès et d'actualisation */
    public function echangerCode(string $code): array
    {
        return $this->requete()->asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_id' => config('services.google_business.client_id'),
            'client_secret' => config('services.google_business.client_secret'),
            'redirect_uri' => self::adresseDeRetour(),
        ])->throw()->json();
    }

    /**
     * Tous les avis de la fiche, avec la note globale et le nombre d'avis.
     *
     * @return array{note: ?float, nombre: int, avis: list<array{identifiant: string, auteur: string, note: int, texte: string, publie_le: string}>}
     */
    public function lire(): array
    {
        [$jeton, $fiche] = $this->acces();
        $avis = [];
        $page = null;

        do {
            $reponse = $this->client($jeton)
                ->get("https://mybusiness.googleapis.com/v4/{$fiche}/reviews", array_filter(['pageSize' => 50, 'pageToken' => $page]))
                ->throw();

            foreach ($reponse->json('reviews', []) as $avisGoogle) {
                $avis[] = $this->avis($avisGoogle);
            }

            $page = $reponse->json('nextPageToken');
        } while ($page);

        $champs = array_keys($reponse->json() ?? []);

        // L'ancienne API peut ne renvoyer que la note et le nombre : la nouvelle API des avis prend le relais.
        if ($avis === [] && (int) $reponse->json('totalReviewCount', 0) > 0) {
            [$avis, $champs] = $this->lireNouvelleApi($jeton, $fiche);
        }

        return [
            'note' => $reponse->json('averageRating'),
            'nombre' => (int) $reponse->json('totalReviewCount', 0),
            'avis' => $avis,
            // Champs de la dernière réponse, pour comprendre une liste vide.
            'champs' => $champs,
        ];
    }

    /**
     * Avis par la Business Profile Reviews API (businessprofilereviews.googleapis.com, à activer dans
     * le projet Google Cloud), dont la fiche se désigne par « locations/… » seulement.
     *
     * @return array{0: list<array{identifiant: string, auteur: string, note: int, texte: string, publie_le: string}>, 1: list<string>}
     */
    private function lireNouvelleApi(string $jeton, string $fiche): array
    {
        $parent = 'locations/'.Str::afterLast($fiche, 'locations/');
        $avis = [];
        $page = null;

        do {
            $reponse = $this->client($jeton)
                ->get("https://businessprofilereviews.googleapis.com/v1alpha/{$parent}/reviews", array_filter(['pageSize' => 50, 'pageToken' => $page]))
                ->throw();

            foreach ($reponse->json('reviews', []) as $avisGoogle) {
                $avis[] = $this->avis($avisGoogle);
            }

            $page = $reponse->json('nextPageToken');
        } while ($page);

        return [$avis, array_keys($reponse->json() ?? [])];
    }

    /**
     * Note globale et nombre d'avis, en une requête d'un seul avis.
     *
     * @return array{note: ?float, nombre: int}
     */
    public function resume(): array
    {
        [$jeton, $fiche] = $this->acces();
        $reponse = $this->client($jeton)
            ->get("https://mybusiness.googleapis.com/v4/{$fiche}/reviews", ['pageSize' => 1])
            ->throw();

        return ['note' => $reponse->json('averageRating'), 'nombre' => (int) $reponse->json('totalReviewCount', 0)];
    }

    /** @return array{0: string, 1: string} jeton d'accès et chemin de la fiche */
    private function acces(): array
    {
        if (isset($this->acces)) {
            return $this->acces;
        }

        $connexion = ConnexionGoogle::actuelle();
        $jeton = $this->jeton($connexion?->jeton_actualisation ?? config('services.google_business.refresh_token'));

        return $this->acces = [$jeton, $connexion?->fiche ?? $this->trouverFiche($jeton)['fiche']];
    }

    /** Jeton d'accès d'une heure, obtenu avec le jeton d'actualisation. */
    private function jeton(string $jetonActualisation): string
    {
        return $this->requete()->asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'refresh_token',
            'client_id' => config('services.google_business.client_id'),
            'client_secret' => config('services.google_business.client_secret'),
            'refresh_token' => $jetonActualisation,
        ])->throw()->json('access_token');
    }

    /**
     * Chemin de la fiche pour l'API des avis (accounts/…/locations/…), retrouvée par son Place ID.
     *
     * @return array{fiche: string, nom_fiche: ?string}
     */
    public function trouverFiche(string $jeton): array
    {
        $placeId = config('site.google_place_id');
        $comptes = $this->client($jeton)
            ->get('https://mybusinessaccountmanagement.googleapis.com/v1/accounts')
            ->throw()->json('accounts', []);

        foreach ($comptes as $compte) {
            $fiches = $this->client($jeton)
                ->get("https://mybusinessbusinessinformation.googleapis.com/v1/{$compte['name']}/locations", ['readMask' => 'name,title,metadata', 'pageSize' => 100])
                ->throw()->json('locations', []);

            foreach ($fiches as $fiche) {
                if (($fiche['metadata']['placeId'] ?? null) === $placeId) {
                    return ['fiche' => "{$compte['name']}/{$fiche['name']}", 'nom_fiche' => $fiche['title'] ?? null];
                }
            }
        }

        throw new RuntimeException("Aucune fiche du compte Google n’a le Place ID {$placeId} (config/site.php).");
    }

    /**
     * @param  array<string, mixed>  $avis
     * @return array{identifiant: string, auteur: string, note: int, texte: string, publie_le: string}
     */
    private function avis(array $avis): array
    {
        return [
            'identifiant' => $avis['reviewId'] ?? Str::afterLast($avis['name'], '/'),
            'auteur' => $this->auteur($avis['reviewer'] ?? []),
            // Énumération ONE…FIVE dans l'ancienne API, entier de 1 à 5 dans la nouvelle.
            'note' => is_int($avis['starRating'] ?? null) ? $avis['starRating'] : (self::ETOILES[$avis['starRating'] ?? ''] ?? 0),
            'texte' => $this->texte($avis['comment'] ?? ''),
            'publie_le' => Carbon::parse($avis['createTime'])->utc()->toDateTimeString(),
        ];
    }

    /**
     * Prénom et initiale du nom (« Camille M. ») : rien de plus n'est gardé ni affiché.
     *
     * @param  array<string, mixed>  $auteur
     */
    private function auteur(array $auteur): string
    {
        $mots = preg_split('/\s+/u', trim($auteur['displayName'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);

        if (($auteur['isAnonymous'] ?? false) || $mots === []) {
            return 'Anonyme';
        }

        return count($mots) === 1 ? $mots[0] : $mots[0].' '.mb_strtoupper(mb_substr(end($mots), 0, 1)).'.';
    }

    /**
     * Texte de l'avis. Pour un avis écrit dans une autre langue, Google joint sa traduction
     * (« (Translated by Google) … (Original) … ») : seul le texte d'origine est gardé.
     */
    private function texte(string $texte): string
    {
        if (str_contains($texte, '(Original)')) {
            $texte = Str::afterLast($texte, '(Original)');
        } elseif (str_contains($texte, '(Translated by Google)')) {
            $texte = Str::before($texte, '(Translated by Google)');
        }

        return trim($texte);
    }

    private function client(string $jeton): PendingRequest
    {
        return $this->requete()->withToken($jeton)->acceptJson();
    }

    /**
     * Requête vers Google. Une erreur passagère (service indisponible ou surchargé, coupure
     * réseau) est retentée trois fois, après 2, 10 et 30 secondes ; les autres échouent aussitôt.
     */
    private function requete(): PendingRequest
    {
        return Http::timeout(20)->retry([2000, 10000, 30000], when: fn (Throwable $exception) => $exception instanceof ConnectionException
            || ($exception instanceof RequestException && in_array($exception->response->status(), [429, 500, 502, 503, 504], true)));
    }
}
