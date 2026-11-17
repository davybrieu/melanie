# Mélanie Photographie

Site de **melanie-photographie.fr** : photographe grossesse, nouveau-né & famille à Dijon.

Laravel 13 · Vue 3 · Inertia v3 (SSR) · Ziggy · Tailwind CSS 4 · interface en français.

## Prérequis

- PHP 8.3+ avec les extensions `gd` (WebP) et `exif` ; `bcmath` en développement (Laravel Lang)
- Composer
- Node.js 20.19+ ou 22.12+

## Installation

```bash
composer setup
```

Installe les dépendances, crée `.env`, génère la clé, lance les migrations (SQLite par défaut) et compile les assets.

## Développement

```bash
composer dev
```

Lance le serveur Laravel, la file d'attente et Vite. En développement, le SSR passe par le serveur Vite (plugin `@inertiajs/vite`) : aucun processus Node séparé.

## Production

```bash
npm run build                 # bundle client (public/build) + bundle SSR (bootstrap/ssr)
php artisan seo:generer       # sitemap.xml et robots.txt (à relancer à chaque déploiement)
php artisan inertia:start-ssr # serveur SSR Node sur 127.0.0.1:13728, à garder actif (Supervisor, etc.)
php artisan avis:actualiser   # note et avis de la fiche Google (planifié chaque matin)
```

Dans le `.env` de production : `APP_URL=https://www.melanie-photographie.fr` (URL canoniques et sitemap), `APP_ENV=production`, `APP_DEBUG=false`, la base de données du serveur (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) et l'envoi des e-mails par Resend (`MAIL_MAILER=resend`, `RESEND_API_KEY`) pour recevoir les demandes de contact : le serveur Laravel VPS bloque les ports SMTP (25, 465, 587). Ne gardez pas les valeurs de `.env.example` : avec `DB_CONNECTION=sqlite`, la base est recréée vide à chaque déploiement (photos, avis et bons cadeaux perdus), et avec `MAIL_MAILER=log`, les demandes de contact ne sont pas envoyées.

En production, `melanie-photographie.fr` redirige (301) vers `www.melanie-photographie.fr`. Les deux domaines doivent pointer vers le serveur (DNS) et être couverts par le certificat SSL. Côté Nginx, `www.melanie-photographie.fr` doit servir le site : aucune redirection de www vers le domaine sans www (réglage par défaut de certains panneaux d'hébergement), sinon les deux redirections tournent en boucle. Les fichiers statiques (images, `sitemap.xml`…) sont servis directement par le serveur web, sans passer par Laravel : pour les rediriger aussi, ajoutez la même règle dans la configuration du serveur.

Le serveur SSR utilise le port 13728 et non 13714, le port par défaut d'Inertia, déjà pris par d'autres sites du serveur. Ce port est défini dans `vite.config.js` (il est compilé dans le bundle SSR) et dans `config/inertia.php` : modifiez les deux ensemble, puis relancez `npm run build`, `php artisan config:cache` (si la configuration est mise en cache) et le serveur SSR.

Sur **Laravel Forge**, activez « Inertia SSR » (daemon du serveur SSR) et « Laravel Scheduler » dans l'onglet Overview du site. Ce dernier crée la tâche cron qui lance `php artisan schedule:run` chaque minute, et donc les tâches de `routes/console.php` : la mise à jour des avis Google et l'effacement des anciens bons cadeaux, chaque matin. Le script de déploiement doit contenir ces deux commandes, à ces places :

```bash
$CREATE_RELEASE()

cd $FORGE_RELEASE_DIRECTORY

# … composer install, migrations, npm run build …

$FORGE_PHP artisan seo:generer                   # dans la nouvelle release, avant sa mise en ligne

$ACTIVATE_RELEASE()

$RESTART_QUEUES()

$FORGE_PHP artisan inertia:stop-ssr --graceful   # Forge relance aussitôt le daemon, avec le nouveau bundle
```

Chaque déploiement crée un nouveau dossier (`releases/…`) : `sitemap.xml` et `robots.txt`, non versionnés, n'y existent que si `seo:generer` tourne dans le script. Générés à la main (SSH), ils disparaissent au déploiement suivant.

Sans `--graceful`, la commande échoue (« Unable to connect to Inertia SSR server. ») dès que le serveur SSR est arrêté, et fait échouer tout le déploiement. Après un changement de port, redémarrez une fois le daemon depuis Forge : l'ancien processus écoute encore sur l'ancien port.

Le site est servi derrière **Cloudflare**. Laravel lit l'adresse IP réelle du visiteur dans l'en-tête `CF-Connecting-IP`, que Cloudflare ajoute de lui-même (aucun réglage à faire, sinon laisser désactivée la transformation « Remove visitor IP headers »), mais seulement pour les requêtes venues des adresses de Cloudflare, listées dans `app/Support/Cloudflare.php`. Si Cloudflare publie de nouvelles plages ([cloudflare.com/ips](https://www.cloudflare.com/ips/)), mettez cette liste à jour.

Sans serveur SSR actif, le site reste fonctionnel (rendu côté client). Les dossiers `public/photos` (variantes d'images) et `storage` doivent être accessibles en écriture.

## Sitemap, robots.txt et llms.txt

`php artisan seo:generer` écrit `public/sitemap.xml` et `public/robots.txt`, sans charger aucune page :

- `sitemap.xml` liste l'adresse de chaque page indexable déclarée dans `config/seo.php` ;
- `robots.txt` autorise tous les robots partout, sauf sur `/up` (contrôle de santé de Laravel), et indique l'adresse du sitemap.

Relancez-la à chaque déploiement. Toute nouvelle page publique doit être ajoutée à `config/seo.php`.

`public/llms.txt`, le résumé du site pour les assistants IA, est rédigé à la main et versionné. Il doit être mis à jour à chaque changement de pages, de séances, de prix, de conditions ou de coordonnées.

## Avis Google

L'accueil affiche la note de la fiche Google et les avis choisis dans l'espace de gestion (voir « Espace de gestion »), mis à jour chaque matin par `php artisan avis:actualiser` (Business Profile API). Mise en place, une fois pour toutes, avec le compte Google propriétaire de la fiche :

1. **Projet** : créez un projet sur [console.cloud.google.com](https://console.cloud.google.com) et notez son numéro.
2. **Accès à l'API** : demandez-le avec le [formulaire de Google](https://support.google.com/business/contact/api_default) (« Application for Basic API Access »), avec le numéro du projet et l'adresse du site. Réponse sous 14 jours environ.
3. **API** : une fois l'accès accordé, activez dans le projet « Google My Business API », « My Business Account Management API » et « My Business Business Information API ».
4. **Écran de consentement OAuth** : type « External », puis publiez-le (« In production »). En test, le jeton d'actualisation expire au bout de 7 jours.
5. **Identifiants** : créez un ID client OAuth de type « Application Web », avec l'URI de redirection autorisée `https://developers.google.com/oauthplayground`. Notez l'ID client et le code secret.
6. **Jeton d'actualisation** (refresh token), sur [l'OAuth Playground](https://developers.google.com/oauthplayground) :
   - roue dentée : cochez « Use your own OAuth credentials », collez l'ID client et le code secret, et laissez « Access type » sur « Offline » ;
   - étape 1 : saisissez la portée `https://www.googleapis.com/auth/business.manage` (champ « Input your own scopes »), cliquez sur « Authorize APIs » et connectez-vous avec le compte de la fiche ; à l'avertissement « Google n'a pas validé cette application », continuez ;
   - étape 2 : cliquez sur « Exchange authorization code for tokens » et copiez le « Refresh token ».
7. **Forge** : dans Environment, renseignez `GOOGLE_PLACE_ID`, `GOOGLE_BUSINESS_CLIENT_ID`, `GOOGLE_BUSINESS_CLIENT_SECRET` et `GOOGLE_BUSINESS_REFRESH_TOKEN`, activez « Laravel Scheduler » (onglet Overview du site), redéployez, puis lancez une fois `php artisan avis:actualiser` (onglet Commands).

Le jeton d'actualisation n'a pas de date d'expiration : utilisé chaque jour, il reste valable. Il faut en créer un nouveau (étape 6) seulement si Google le révoque : accès retiré depuis le compte Google, écran de consentement repassé en test, ou plus de 100 jetons créés pour le même ID client (les plus anciens sont annulés). La commande échoue alors (`invalid_grant`) : l'erreur est consignée dans le journal de Laravel (`storage/logs`), sans e-mail, et la date de dernière mise à jour de la page Avis Google de l'espace de gestion n'avance plus. Une panne passagère de Google (erreur 503 par exemple) est retentée, et la mise à jour du lendemain prend le relais. Tant que la mise à jour échoue, la note et les avis déjà enregistrés restent affichés, et la commande réessaie chaque matin. Les règles des Business Profile APIs limitent pourtant ce stockage à 30 jours, sous peine de désactivation du projet API : Mélanie a choisi de garder les avis au-delà.

## Espace de gestion

L'espace de gestion, à l'adresse `/admin` (`https://www.melanie-photographie.fr/admin`), a trois rubriques : les bons cadeaux, les avis Google et les photos. Sur mobile, elles sont dans le menu (bouton en haut à droite).

**Mise en place** : dans Forge (Environment), renseignez `ADMIN_EMAIL` (votre adresse e-mail) et `ADMIN_MOT_DE_PASSE` (un mot de passe long, propre à ce site), puis redéployez : la migration crée la table des bons. Tant que l'une des deux valeurs est vide, `/admin` répond 404. Pour ne pas laisser le mot de passe lisible dans le `.env`, `ADMIN_MOT_DE_PASSE` accepte aussi son empreinte bcrypt, à écrire entre apostrophes (`'$2y$12$…'`) et à générer par exemple avec `php -r "echo password_hash('le mot de passe', PASSWORD_BCRYPT), PHP_EOL;"`. Changer l'adresse ou le mot de passe déconnecte les sessions ouvertes.

**Bons cadeaux** : créez les bons, téléchargez leur image à imprimer et suivez ceux déjà créés (valides, utilisés ou expirés).

- remplissez le formulaire (pour qui, de la part de qui, séance, message, dates) : l'aperçu de l'image suit chaque modification ;
- « Créer le bon cadeau » lui attribue un numéro (MP-7KQ4MZ, demandé à la réservation), puis « Télécharger l'image » donne le fichier à imprimer : un JPEG au format A5 paysage (21 × 14,8 cm) en 300 dpi, à imprimer en « Taille réelle » ou à envoyer tel quel à un imprimeur ;
- la liste retrouve un bon par nom ou par numéro ; chaque bon peut être retéléchargé, modifié, marqué comme utilisé (le jour de la séance) ou supprimé.

La validité proposée (6 mois) vient de `resources/js/data/conditions.js` ; le nom, l'accroche et le contenu de la séance, de `resources/js/data/seances.js`. Les bons sont effacés automatiquement trois ans après la fin de leur validité ou leur utilisation (`php artisan model:prune`, lancé chaque jour par le « Laravel Scheduler »).

**Avis Google** : la page liste tous les avis de votre fiche, les plus récents d'abord ; une note laissée sans commentaire porte la mention « Sans commentaire », ici comme sur l'accueil. L'interrupteur « Afficher sur le site » de chaque avis l'ajoute à la page d'accueil ou l'en retire, aussitôt. Un nouvel avis arrive masqué : la mise à jour de chaque matin l'ajoute à la liste, et il n'apparaît sur l'accueil que si vous l'affichez. Vos choix sont gardés d'un jour à l'autre.

**Photos** : la page présente les deux photos du site (votre portrait, photo du bon cadeau), puis les photos de chaque séance, dans l'ordre du site : la 1re est la photo principale (haut de la page de la séance, accueil, couverture du portfolio, tarifs), les 8 suivantes forment la galerie de la page (les deux premières apparaissent aussi dans l'aperçu du portfolio de l'accueil), les autres, autant que vous voulez, ne sont que dans le portfolio (un bouton sous la galerie y invite) ; toutes sont dans le portfolio.

- « Ajouter des photos » : choisissez une ou plusieurs photos, puis décrivez chacune. Ce texte alternatif, obligatoire, est lu par Google et par les lecteurs d'écran, et il donne son nom au fichier : décrivez ce que montre la photo (qui, quoi, où), avec un texte différent pour chaque photo.
- Les photos sont réduites dans votre navigateur avant l'envoi (2400 px, JPEG), sans leurs métadonnées (position GPS du téléphone…) ; il leur faut au moins 1000 px sur le plus grand côté.
- Le crayon modifie le texte alternatif, les flèches changent l'ordre, l'étoile fait d'une photo la photo principale et la corbeille la retire du site.

Les photos sont gardées dans la base de données : elles survivent aux déploiements et partent avec ses sauvegardes.

## Photos

Ajoutez les photos dans l'espace de gestion (rubrique « Photos », voir plus haut) : le site les redimensionne et les convertit en WebP tout seul. Votre portrait est aussi gardé dans `database/photos/portrait.jpg` : une base neuve le reçoit d'office.

Les autres images du site (logos, décors) sont aussi en WebP. Pour en ajouter une, convertissez-la d'abord en WebP (qualité 80), puis utilisez le `.webp`. Les exceptions (favicon, icônes, image de partage `og-image.jpg`) sont détaillées dans `CLAUDE.md`.

## Modifier les contenus

| Quoi | Où |
|---|---|
| Tarifs, durées, accroches des séances | `resources/js/data/seances.js` |
| Acompte, paiement, livraison, report, bon cadeau, zone de déplacement et communes desservies | `resources/js/data/conditions.js` (repris dans la FAQ, les CGV et sur l'accueil) |
| Questions / réponses de la FAQ | `resources/js/data/faq.js` |
| E-mail du site (pages légales, demandes du formulaire) | `.env` (`MAIL_FROM_ADDRESS`) |
| Téléphone | `.env` (`SITE_TELEPHONE`) et `config/site.php` |
| Anti-spam du formulaire (hCaptcha) | `.env` (`HCAPTCHA_SITE_KEY`, `HCAPTCHA_SECRET`) |
| Fiche Google (Place ID) | `.env` (`GOOGLE_PLACE_ID`) et `config/site.php` |
| Avis Google (Business Profile API) | `.env` (`GOOGLE_BUSINESS_CLIENT_ID`, `GOOGLE_BUSINESS_CLIENT_SECRET`, `GOOGLE_BUSINESS_REFRESH_TOKEN`) |
| Avis affichés sur l'accueil | espace de gestion, page « Avis Google » (`/admin/avis`) |
| Accès à l'espace de gestion (`/admin`) | `.env` (`ADMIN_EMAIL`, `ADMIN_MOT_DE_PASSE`) |
| Textes des pages | `resources/js/pages/*.vue` |
| Pages du sitemap | `config/seo.php` |
| Résumé du site pour les IA | `public/llms.txt` (à tenir à jour à la main) |

## Avant la mise en ligne

- [ ] Compléter les champs surlignés **[À compléter]** des pages Mentions légales et CGV (SIRET, adresse, médiateur…), et faire relire les CGV.
- [ ] Confirmer les moyens de paiement (`resources/js/data/conditions.js`).
- [ ] Ajouter les photos dans l'espace de gestion (rubrique « Photos »).
- [ ] Relire et personnaliser la page « Mon univers » (`resources/js/pages/APropos.vue`).
- [ ] Créer la boîte `contact@melanie-photographie.fr` chez OVH, avec une redirection vers la boîte personnelle, et configurer l'envoi par Resend : compte sur resend.com, domaine `melanie-photographie.fr` ajouté (région Irlande, eu-west-1) et vérifié par les enregistrements DNS que Resend indique (à créer chez Cloudflare, sans le proxy orange), clé API (accès « Sending » à ce domaine), puis dans Forge `MAIL_MAILER=resend` et `RESEND_API_KEY`.
- [ ] Avis Google : suivre la section « Avis Google » (accès à l'API, jeton d'actualisation, Forge).
- [ ] Espace de gestion : renseigner `ADMIN_EMAIL` et `ADMIN_MOT_DE_PASSE` dans Forge (section « Espace de gestion »).

## Structure

- `routes/web.php` : pages du site (silo `/photographe-{séance}-dijon`, `/portfolio/{catégorie}`…)
- `app/Http/Controllers` : pages, portfolio, contact, photos ; `Admin/` : connexion, bons cadeaux, avis Google et photos · `app/Console/Commands` : commandes `seo:generer` et `avis:actualiser`
- `app/Support/FicheGoogle.php` : lecture de la fiche Google (Business Profile API) · `app/Support/Photos.php` : photos (variantes WebP, ordre, ajout et suppression) · `app/Models` : note et avis Google, bons cadeaux, photos
- `resources/js/pages/Admin/` et `resources/js/layouts/AdminLayout.vue` : espace de gestion · `resources/js/admin/bonCadeau.js` : image à imprimer des bons cadeaux · `resources/js/admin/photos.js` : préparation des photos avant l'envoi
- `resources/js/pages/` : pages Inertia · `resources/js/components/` : composants (DA) · `resources/js/layouts/` : en-tête et pied de page
- `resources/js/app.js` : point d'entrée client **et** SSR
- `resources/views/app.blade.php` : template racine · `resources/views/mail/` : e-mail de demande de contact · `resources/views/vendor/mail/` : mise en page des e-mails (logo, sans pied de page)
- `public/images/marque/` : logo, monogramme, fleurs, image de partage
- `resources/fonts/` : polices du site (WOFF2), déclarées dans `vite.config.js`

## Routes côté Vue (Ziggy)

Dans les templates, `route()` est disponible directement :

```vue
<Link :href="route('tarifs')">Tarifs</Link>
```

Dans `<script setup>`, passer par `inject` pour que le code fonctionne aussi en SSR :

```vue
<script setup>
import { inject } from 'vue';

const route = inject('route');
</script>
```

## Traductions

Les fichiers français sont dans `lang/fr` et `lang/fr.json` (générés par [Laravel Lang](https://laravel-lang.com)). Pour les mettre à jour :

```bash
php artisan lang:update
```
