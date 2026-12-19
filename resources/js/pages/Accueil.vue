<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, inject } from 'vue';
import AppelReservation from '../components/AppelReservation.vue';
import AvisGoogle from '../components/AvisGoogle.vue';
import Bouton from '../components/Bouton.vue';
import Fleur from '../components/Fleur.vue';
import Icone from '../components/Icone.vue';
import Photo from '../components/Photo.vue';
import Pinceau from '../components/Pinceau.vue';
import Seo from '../components/Seo.vue';
import Separateur from '../components/Separateur.vue';
import TitreSection from '../components/TitreSection.vue';
import { useSite } from '../composables/useSite';
import { conditions } from '../data/conditions';
import { parcours } from '../data/parcours';
import { euros, photoSupplementaire, photosIncluses, seances } from '../data/seances';
import { entrepriseJsonLd, siteWebJsonLd } from '../data/seo';

const props = defineProps({
    photos: { type: Object, required: true },
    // Note et avis de la fiche Google (commande app:sync-google-reviews) ; null tant qu'il n'y en a pas.
    avis: { type: Object, default: null },
});

const route = inject('route');
const site = useSite();

const univers = [
    { ...seances.grossesse, titre: 'Séance photo grossesse à Dijon', texte: 'Le ventre qui s’arrondit, les mains qui s’y posent, la douceur de l’attente.' },
    { ...seances['nouveau-ne'], titre: 'Photographe naissance et nouveau-né à domicile', texte: 'Les petits doigts, les premiers bâillements, une bulle de tendresse.' },
    { ...seances.famille, titre: 'Séance photo bébé et famille en extérieur', texte: 'Les rires, les câlins, les éclats de vie : votre famille telle qu’elle est.' },
];

const engagements = [
    { icone: 'coeur', texte: 'Des images naturelles & authentiques' },
    { icone: 'appareil', texte: 'Douceur, bienveillance & patience' },
    { icone: 'brin', texte: 'Une expérience simple & agréable' },
    { icone: 'coeurs', texte: 'Des souvenirs qui vous ressemblent' },
];

// « Comment se déroule votre séance photo ? » : le lieu et le moment de chaque séance, repris des pages séances.
const pratique = [
    {
        route: 'grossesse',
        lien: 'Grossesse : entre le 7e et le 8e mois',
        texte: 'Entre le 7e et le 8e mois, quand le ventre est bien rond : en extérieur, dans la lumière dorée de fin de journée, ou chez vous pour une ambiance cocooning.',
    },
    {
        route: 'nouveau-ne',
        lien: 'Nouveau-né : dans ses premiers jours, chez vous',
        texte: 'Je viens chez vous dans les premiers jours de bébé, idéalement entre 5 et 15 jours, pour des photos de nouveau-né tout en douceur, à son rythme et en toute sécurité.',
    },
    {
        route: 'famille',
        lien: 'Famille : en extérieur ou à la maison',
        texte: 'Le Parc de la Colombière, le Plateau de Chenôve, les vignes, ou votre salon : les enfants jouent, rient, et je photographie votre famille telle qu’elle est.',
    },
];

const offres = Object.values(seances);
const prixMini = Math.min(...offres.map((offre) => offre.prix));

const mosaique = computed(() => (props.photos.mosaique.length ? props.photos.mosaique : Array(6).fill(null)));
</script>

<template>
    <Seo
        titre="Photographe Dijon : Grossesse & Famille | Mélanie Photographie"
        :description="`Mélanie Photographie : votre photographe grossesse, naissance et famille à Dijon. Séances photo douces et naturelles à domicile ou en extérieur dès ${euros(prixMini)}.`"
        :json-ld="[siteWebJsonLd(site), entrepriseJsonLd(site)]"
    />

    <!-- En-tête : centré, sans photo (choix de Mélanie) ; sur ordinateur, plus grand, il occupe le premier écran -->
    <section class="relative isolate overflow-hidden">
        <Fleur variante="gypsophile" class="absolute -top-8 -left-12 -z-10 w-44 opacity-80 sm:w-60" />
        <div class="conteneur pt-16 pb-8 text-center sm:pt-24 sm:pb-10 lg:flex lg:min-h-[calc(100svh-5rem)] lg:flex-col lg:justify-center lg:py-16">
            <div class="mx-auto max-w-3xl lg:max-w-5xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-or-300 bg-creme-50 px-4 py-1.5 text-sm text-cacao-700 lg:px-5 lg:py-2 lg:text-[0.95rem]">
                    <Icone nom="localisation" class="size-4 text-or-500" />
                    {{ conditions.deplacements }}
                </p>
                <h1 class="mt-6 text-[2.35rem] leading-[1.1] text-balance sm:text-[3.2rem] lg:mt-8 lg:text-[4.25rem] lg:leading-[1.05] xl:text-[4.5rem]">Photographe grossesse, <span class="whitespace-nowrap">nouveau-né</span> et famille à Dijon</h1>
                <p class="texte-courant mx-auto mt-6 max-w-xl text-balance lg:mt-8 lg:max-w-2xl lg:text-[1.25rem]">
                    Des photos douces et naturelles, prises à votre rythme, pour garder une trace des moments qui passent trop vite. Basée à Chenôve, aux portes de Dijon, je me déplace chez vous ou en extérieur sur toute l’agglomération dijonnaise.
                </p>
                <p class="mt-7 lg:mt-9">
                    <span class="manuscrit relative isolate inline-block px-6 pt-3 pb-1 text-[1.95rem] sm:text-[2.5rem] lg:text-[3.1rem]">
                        <Pinceau class="text-poudre-200" />
                        Des souvenirs vrais, remplis d’émotions
                    </span>
                </p>
                <div class="mt-10 flex flex-wrap justify-center gap-4 lg:mt-12">
                    <Bouton :href="route('a-propos')">Découvrir mon univers</Bouton>
                    <Bouton :href="route('contact')" variante="contour">Parler de votre projet</Bouton>
                </div>
            </div>
        </div>
    </section>

    <!-- Positionnement -->
    <section class="py-20 sm:py-28">
        <div class="conteneur max-w-3xl text-center">
            <Separateur icone="appareil" />
            <p class="mt-10 font-serif text-[1.6rem] leading-snug text-balance text-cacao-800 sm:text-[2.1rem]">
                Je photographie les histoires qui commencent, les ventres qui s’arrondissent, les petits doigts qui s’accrochent et les familles telles qu’elles sont aujourd’hui.
            </p>
            <p class="surtitre mt-10 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[0.8rem]">
                <Link :href="route('grossesse')" class="hover:text-cacao-800">Grossesse</Link>
                <span class="text-or-500">—</span>
                <Link :href="route('nouveau-ne')" class="hover:text-cacao-800">Nouveau-né</Link>
                <span class="text-or-500">—</span>
                <Link :href="route('famille')" class="hover:text-cacao-800">Famille</Link>
            </p>
        </div>
    </section>

    <!-- Les trois univers -->
    <section class="pb-24 sm:pb-32">
        <div class="conteneur">
            <TitreSection surtitre="Mes séances" titre="Vos séances photo à Dijon : maternité, naissance et famille" />
            <div class="mt-14 grid gap-14 md:grid-cols-3 md:gap-8 lg:gap-12">
                <article v-for="seance in univers" :key="seance.cle" class="group text-center">
                    <Link :href="route(seance.route)" class="block">
                        <Photo
                            :photo="photos.univers[seance.cle]"
                            :libelle="`Photo ${seance.nom.toLowerCase()}`"
                            sizes="(min-width: 768px) 30vw, 100vw"
                            class="mx-auto aspect-[4/5] max-w-sm rounded-t-full transition-shadow duration-500 group-hover:shadow-[0_24px_50px_-30px_rgba(75,52,40,0.6)]"
                        />
                        <p class="surtitre mt-7">{{ seance.nom }}</p>
                        <h3 class="mt-2 text-2xl leading-snug text-balance">{{ seance.titre }}</h3>
                        <p class="manuscrit mt-1 text-[2.1rem]">{{ seance.accroche }}</p>
                        <p class="mx-auto mt-3 max-w-xs text-[0.97rem] leading-relaxed text-cacao-700">{{ seance.texte }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-[0.7rem] tracking-[0.24em] text-cacao-800 uppercase">
                            Découvrir
                            <Icone nom="fleche" class="size-4 transition-transform duration-300 group-hover:translate-x-1" />
                        </span>
                    </Link>
                </article>
            </div>
        </div>
    </section>

    <!-- Pourquoi me choisir -->
    <section class="border-y border-creme-300 bg-creme-50 py-20 sm:py-24">
        <div class="conteneur">
            <h2 class="text-center font-script text-[3.2rem] leading-none text-taupe-600 sm:text-6xl">Pourquoi me choisir ?</h2>
            <ul class="mt-12 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                <li v-for="engagement in engagements" :key="engagement.texte" class="text-center">
                    <span class="mx-auto grid size-20 place-items-center rounded-full bg-poudre-100 text-cacao-800">
                        <Icone :nom="engagement.icone" class="size-9" />
                    </span>
                    <p class="mx-auto mt-4 max-w-[12rem] text-[0.97rem] leading-snug text-cacao-700">{{ engagement.texte }}</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Aperçu du portfolio -->
    <section class="py-24 sm:py-32">
        <div class="conteneur">
            <TitreSection surtitre="Portfolio" titre="Un aperçu de mon travail" manuscrit="Des moments éphémères, des souvenirs pour toujours" />
            <div class="mt-14 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3">
                <Photo
                    v-for="(photo, i) in mosaique"
                    :key="photo?.src ?? i"
                    :photo="photo"
                    sizes="(min-width: 768px) 33vw, 50vw"
                    class="aspect-[4/5]"
                    :class="i % 3 === 1 ? 'md:translate-y-8' : ''"
                />
            </div>
            <div class="mt-16 text-center md:mt-20">
                <Bouton :href="route('portfolio')" variante="contour">Voir le portfolio</Bouton>
            </div>
        </div>
    </section>

    <!-- Mon univers -->
    <section class="relative isolate overflow-hidden bg-creme-200 py-24 sm:py-32">
        <div class="conteneur grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
            <div class="relative isolate mx-auto w-full max-w-md">
                <Photo :photo="photos.portrait" libelle="Votre portrait" sizes="(min-width: 1024px) 40vw, 90vw" class="aspect-[4/5] rounded-t-full" />
                <!-- Derrière la photo : son voile aquarelle ne doit pas passer sur l'image -->
                <Fleur variante="gypsophile-coeur" differee class="absolute -right-12 -bottom-20 -z-10 w-36 sm:w-44" />
            </div>
            <div class="text-center lg:text-left">
                <p class="surtitre">Mon univers</p>
                <h2 class="mt-3 text-[2.2rem] leading-tight sm:text-5xl">Bonjour, moi c’est Mélanie</h2>
                <p class="texte-courant mt-6">
                    J’ai {{ site.age }} ans, je suis maman de {{ parcours.enfants }} enfants, je vis à Chenôve et je suis photographe à Dijon et dans ses alentours. Je photographie la grossesse, les premiers jours de bébé et les familles, avec une envie simple : créer des images douces et naturelles, dans lesquelles vous vous reconnaissez vraiment.
                </p>
                <p class="texte-courant mt-4">Vous vivez le moment, je m’occupe de le garder pour toujours.</p>
                <div class="mt-9">
                    <Bouton :href="route('a-propos')" variante="lien">Découvrir mon univers</Bouton>
                </div>
            </div>
        </div>
    </section>

    <!-- Ancrage local : Chenôve, aux portes de Dijon (paragraphe à la place de la liste des communes) -->
    <section class="border-b border-creme-300 bg-creme-50 py-20 sm:py-28">
        <div class="conteneur max-w-3xl">
            <TitreSection surtitre="Chenôve & Dijon" titre="Votre photographe basée à Chenôve, au cœur de la métropole dijonnaise" />
            <p class="texte-courant mt-8 text-center text-balance">
                Installée à {{ site.commune }} ({{ site.code_postal }}), aux portes sud de Dijon, j’accompagne les familles dans toute l’agglomération dijonnaise, notamment à
                Talant, Marsannay-la-Côte et Longvic. Selon vos envies, nous réalisons votre séance photo dans le cocon de votre domicile ou en plein air dans les plus beaux
                décors naturels du secteur, comme le Plateau de Chenôve, les vignes de la Côte de Nuits ou le Parc de la Colombière à Dijon.
            </p>

            <h2 class="mt-16 text-center text-[2rem] leading-[1.15] text-balance sm:text-[2.75rem]">Comment se déroule votre séance photo ?</h2>
            <ul class="mt-10 space-y-8">
                <li v-for="seance in pratique" :key="seance.route" class="border-t border-creme-300 pt-8">
                    <h3 class="text-2xl">
                        <Link :href="route(seance.route)" class="group inline-flex items-center gap-3 transition-colors hover:text-brique">
                            {{ seance.lien }}
                            <Icone nom="fleche" class="size-5 shrink-0 text-or-500 transition-transform duration-300 group-hover:translate-x-1" />
                        </Link>
                    </h3>
                    <p class="texte-courant mt-3">{{ seance.texte }}</p>
                </li>
            </ul>
            <p class="texte-courant mt-10 border-t border-creme-300 pt-8 text-center text-balance">
                À la fin de la séance, nous choisissons ensemble vos photos ; retouchées avec soin, elles vous sont livrées {{ conditions.livraison }}, en haute
                définition.
            </p>
        </div>
    </section>

    <AvisGoogle v-if="avis" :fiche="avis" />

    <!-- Tarifs -->
    <section class="py-24 sm:py-32">
        <div class="conteneur">
            <TitreSection surtitre="Mes offres" coeurs titre="Tarifs" majuscules />
            <ul class="mt-12 grid gap-5 md:grid-cols-3">
                <li v-for="offre in offres" :key="offre.cle" class="flex flex-col rounded-2xl border border-creme-300 bg-creme-50 px-6 py-8 text-center">
                    <span class="mx-auto grid size-16 place-items-center rounded-full bg-poudre-100 text-cacao-800">
                        <Icone :nom="offre.icone" class="size-8" />
                    </span>
                    <h3 class="mt-5 text-lg tracking-[0.1em] uppercase">{{ offre.nom }}</h3>
                    <p class="manuscrit mt-1 text-[1.75rem]">{{ offre.accroche }}</p>
                    <p class="mt-auto pt-4 font-serif text-4xl text-brique">{{ euros(offre.prix) }}</p>
                </li>
            </ul>
            <p class="mt-8 text-center text-cacao-700">
                {{ photosIncluses }} photos retouchées incluses dans chaque séance, puis {{ euros(photoSupplementaire) }} par photo supplémentaire.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <Bouton :href="route('contact')">Me contacter</Bouton>
                <Bouton :href="route('tarifs')" variante="contour">Voir les tarifs en détail</Bouton>
            </div>

            <div class="mt-20 flex flex-col items-center gap-6 rounded-2xl bg-poudre-100 px-8 py-10 text-center sm:flex-row sm:text-left">
                <span class="grid size-16 shrink-0 place-items-center rounded-full bg-creme-50 text-cacao-800">
                    <Icone nom="cadeau" class="size-8" />
                </span>
                <div class="flex-1">
                    <h2 class="text-2xl">Offrir une séance photo</h2>
                    <p class="mt-1 text-cacao-700">Pour une future maman, une naissance ou une famille : un souvenir qui dure toute la vie.</p>
                </div>
                <Bouton :href="route('bon-cadeau')">Le bon cadeau</Bouton>
            </div>
        </div>
    </section>

    <AppelReservation />
</template>
