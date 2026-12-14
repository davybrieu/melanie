<script setup>
import { Link } from '@inertiajs/vue3';
import { inject } from 'vue';
import { useConsentement } from '../composables/useConsentement';
import { useSite } from '../composables/useSite';
import CarteGoogle from './CarteGoogle.vue';
import Fleur from './Fleur.vue';
import Icone from './Icone.vue';

const route = inject('route');
const site = useSite();
const { rouvrir } = useConsentement();
const annee = new Date().getFullYear();

const colonnes = [
    {
        titre: 'Séances',
        liens: [
            { libelle: 'Photographe grossesse', route: 'grossesse' },
            { libelle: 'Photographe naissance et nouveau-né', route: 'nouveau-ne' },
            { libelle: 'Photographe famille', route: 'famille' },
            { libelle: 'Tarifs', route: 'tarifs' },
            { libelle: 'Bon cadeau', route: 'bon-cadeau' },
        ],
    },
    {
        titre: 'Découvrir',
        liens: [
            { libelle: 'Portfolio', route: 'portfolio' },
            { libelle: 'Mon univers', route: 'a-propos' },
            { libelle: 'Questions fréquentes', route: 'faq' },
            // Page externe (Google) : lien classique, pas de navigation Inertia (voir le modèle).
            { libelle: 'Laisser un avis Google', route: 'avis', externe: true },
            { libelle: 'Contact', route: 'contact' },
        ],
    },
];
</script>

<template>
    <footer class="relative isolate overflow-hidden border-t border-creme-300 bg-creme-50">
        <Fleur variante="gypsophile-coeur" differee class="absolute right-4 bottom-16 -z-10 w-32 opacity-60 sm:w-44" />

        <div class="conteneur py-16 sm:py-20">
            <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]">
                <div class="text-center lg:text-left">
                    <Link :href="route('accueil')" class="inline-block" aria-label="Mélanie Photographie, accueil">
                        <img src="/images/marque/logo-mp.webp" width="320" height="188" alt="Mélanie Photographie" loading="lazy" class="w-40" />
                    </Link>
                    <p class="mt-5 text-[0.95rem] text-cacao-700">{{ site.metier }}</p>
                </div>

                <nav v-for="colonne in colonnes" :key="colonne.titre" :aria-label="colonne.titre" class="text-center lg:text-left">
                    <p class="surtitre">{{ colonne.titre }}</p>
                    <ul class="mt-5 space-y-3">
                        <li v-for="lien in colonne.liens" :key="lien.route">
                            <!-- /avis redirige vers Google : en navigation Inertia (requête XHR), le navigateur bloque
                                 cette redirection vers un autre site et rien ne se passe. D'où une balise <a> classique. -->
                            <a
                                v-if="lien.externe"
                                :href="route(lien.route)"
                                target="_blank"
                                rel="noopener"
                                class="text-[0.95rem] text-cacao-700 transition-colors hover:text-brique"
                                >{{ lien.libelle }}</a
                            >
                            <Link v-else :href="route(lien.route)" class="text-[0.95rem] text-cacao-700 transition-colors hover:text-brique">{{ lien.libelle }}</Link>
                        </li>
                    </ul>
                </nav>

                <div class="text-center lg:text-left">
                    <p class="surtitre">Me trouver</p>
                    <!-- Nom, adresse et téléphone, identiques à ceux de la fiche Google (classement local) -->
                    <address class="mt-5 space-y-3 text-[0.95rem] not-italic">
                        <p class="font-serif text-lg text-cacao-800">{{ site.nom }}</p>
                        <p class="inline-flex items-start gap-2.5">
                            <Icone nom="localisation" class="mt-0.5 size-5 shrink-0 text-or-500" />
                            <span>
                                {{ site.adresse }}<br />
                                {{ site.code_postal }} {{ site.commune }} (agglomération de {{ site.ville }})
                            </span>
                        </p>
                        <p v-if="site.telephone">
                            <a :href="site.telephoneUrl" class="inline-flex items-center gap-2.5 transition-colors hover:text-brique">
                                <Icone nom="telephone" class="size-5 shrink-0 text-or-500" /> {{ site.telephone }}
                            </a>
                        </p>
                        <p class="text-cacao-700">Accueil sur rendez-vous à {{ site.commune }} et déplacements sur {{ site.ville }} et sa métropole.</p>
                    </address>
                    <ul class="mt-6 flex justify-center gap-3 lg:justify-start" aria-label="Réseaux sociaux">
                        <li v-for="reseau in site.reseaux" :key="reseau.nom">
                            <a
                                :href="reseau.url"
                                target="_blank"
                                rel="noopener"
                                :aria-label="reseau.nom"
                                :title="reseau.nom"
                                class="grid size-11 place-items-center rounded-full border border-cacao-800/30 text-cacao-800 transition-colors hover:border-cacao-800 hover:bg-cacao-800 hover:text-creme-50"
                            >
                                <Icone :nom="reseau.icone" class="size-5" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-14">
                <CarteGoogle />
            </div>
        </div>

        <div class="border-t border-creme-300">
            <div class="conteneur flex flex-col items-center justify-between gap-3 py-6 text-xs tracking-wide text-taupe-500 sm:flex-row">
                <p>© {{ annee }} {{ site.nom }}</p>
                <ul class="flex flex-wrap justify-center gap-x-5 gap-y-1">
                    <li><Link :href="route('mentions-legales')" class="hover:text-cacao-800">Mentions légales</Link></li>
                    <li><Link :href="route('confidentialite')" class="hover:text-cacao-800">Confidentialité</Link></li>
                    <li><Link :href="route('cgv')" class="hover:text-cacao-800">CGV</Link></li>
                    <li><button type="button" class="hover:text-cacao-800" @click="rouvrir">Gestion des cookies</button></li>
                </ul>
            </div>
        </div>
    </footer>
</template>
