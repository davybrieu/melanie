<script setup>
import { computed, inject } from 'vue';
import AppelReservation from '../components/AppelReservation.vue';
import Bouton from '../components/Bouton.vue';
import CarteTarif from '../components/CarteTarif.vue';
import Faq from '../components/Faq.vue';
import FilAriane from '../components/FilAriane.vue';
import Fleur from '../components/Fleur.vue';
import Icone from '../components/Icone.vue';
import Photo from '../components/Photo.vue';
import Seo from '../components/Seo.vue';
import TitreSection from '../components/TitreSection.vue';
import { useSite } from '../composables/useSite';
import { conditions, rayon } from '../data/conditions';
import { faqTarifs } from '../data/faq';
import { euros, photoSupplementaire, photosIncluses, seances } from '../data/seances';
import { serviceJsonLd } from '../data/seo';

defineProps({
    photos: { type: Object, required: true },
});

const route = inject('route');
const site = useSite();

const offres = [seances.grossesse, seances['nouveau-ne'], seances.famille];

// Questions tarifs les plus utiles ici ; la liste complète est sur la page FAQ.
const questions = faqTarifs.filter((_, i) => [1, 2, 3, 4, 7, 8, 10, 14].includes(i));

// Pas de FAQPage ici : les questions sont balisées une seule fois, sur la page FAQ.
const jsonLd = computed(() => offres.map((offre) => serviceJsonLd(site.value, route, offre)));

// Ce que comprend chaque séance (seances.js et conditions.js).
const inclusPartout = [
    `${photosIncluses} photos retouchées, choisies ensemble à la fin de la séance`,
    `Des photos livrées en haute définition, ${conditions.livraison}`,
    'Le prêt de tenues pour les séances grossesse et nouveau-né',
    `${conditions.deplacements.replace('Déplacements', 'Les déplacements')}, sans frais`,
];

const engagements = [
    { icone: 'coeur', texte: 'Des images naturelles & authentiques' },
    { icone: 'appareil', texte: 'Douceur, bienveillance & patience' },
    { icone: 'brin', texte: 'Une expérience simple & agréable' },
    { icone: 'coeurs', texte: 'Des souvenirs qui vous ressemblent' },
];
</script>

<template>
    <Seo
        titre="Tarifs Séance Photo Dijon | Mélanie Photographie"
        :description="`Découvrez les tarifs transparents de Mélanie Photographie à Dijon : séance famille dès ${euros(seances.famille.prix)}, grossesse et nouveau-né à ${euros(seances.grossesse.prix)}. ${photosIncluses} photos HD incluses.`"
        :json-ld="jsonLd"
    />

    <section class="relative isolate overflow-hidden pt-8 pb-20 sm:pb-28">
        <!-- Masquées sur mobile, comme sur la page contact : la fleur y deviendrait le plus grand élément
             affiché (LCP), mesuré à l'arrivée de l'image au lieu de l'affichage du titre. Sur grand écran,
             la pampa l'est : elle est chargée en priorité. -->
        <Fleur variante="pampa" prioritaire visible-des="md" class="absolute top-6 -right-10 -z-10 hidden w-60 opacity-80 md:block" />
        <Fleur variante="gypsophile" visible-des="md" class="absolute top-28 -left-14 -z-10 hidden w-48 opacity-70 md:block" />

        <div class="conteneur">
            <FilAriane :liens="[{ libelle: 'Tarifs' }]" />

            <TitreSection class="mt-12" balise="h1" surtitre="Mes offres" titre="Tarifs des séances photo à Dijon et Chenôve" manuscrit="Des souvenirs vrais, remplis d’émotions" />

            <div class="mt-14 grid gap-6 lg:grid-cols-[minmax(0,0.42fr)_minmax(0,1fr)] lg:gap-10">
                <div class="hidden flex-col gap-4 lg:flex">
                    <Photo :photo="photos.grossesse" libelle="Photo grossesse" sizes="30vw" class="aspect-[5/4] flex-1 rounded-sm" />
                    <Photo :photo="photos['nouveau-ne']" libelle="Photo nouveau-né" sizes="30vw" class="aspect-[5/4] flex-1 rounded-sm" />
                    <Photo :photo="photos.famille" libelle="Photo famille" sizes="30vw" class="aspect-[5/4] flex-1 rounded-sm" />
                </div>
                <div class="space-y-5">
                    <h2 class="text-center text-[1.7rem] leading-tight sm:text-3xl lg:text-left">Mes formules photo : grossesse, nouveau-né et famille</h2>
                    <CarteTarif v-for="offre in offres" :key="offre.cle" :offre="offre" balise="h3" />
                </div>
            </div>

            <!-- Photo supplémentaire · Pourquoi me choisir · Bon cadeau -->
            <div class="mt-10 grid gap-5 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.5fr)_minmax(0,1fr)]">
                <div class="rounded-2xl border border-creme-300 bg-creme-50 p-7 text-center lg:text-left">
                    <p class="inline-flex items-center gap-3 text-[0.8rem] tracking-[0.18em] text-cacao-800 uppercase">
                        <Icone nom="image" class="size-6 text-cacao-700" /> Photo supplémentaire
                    </p>
                    <p class="mt-4 font-serif text-3xl text-brique">{{ euros(photoSupplementaire) }} <span class="font-sans text-base text-taupe-600">/ photo</span></p>
                    <p class="mt-2 text-sm text-taupe-600">À choisir sur place, avec vos photos incluses.</p>
                </div>

                <div class="rounded-2xl border border-creme-300 bg-creme-50 p-7">
                    <h2 class="text-center font-script text-[2.6rem] leading-none text-taupe-600">Pourquoi me choisir ?</h2>
                    <ul class="mt-6 grid grid-cols-2 gap-6 sm:grid-cols-4">
                        <li v-for="engagement in engagements" :key="engagement.texte" class="text-center">
                            <span class="mx-auto grid size-14 place-items-center rounded-full bg-poudre-100 text-cacao-800">
                                <Icone :nom="engagement.icone" class="size-7" />
                            </span>
                            <p class="mt-3 text-[0.85rem] leading-snug text-cacao-700">{{ engagement.texte }}</p>
                        </li>
                    </ul>
                </div>

                <!-- Bon cadeau : la commande passe par le formulaire de contact, pré-rempli -->
                <div class="flex flex-col items-center rounded-2xl bg-poudre-100 p-7 text-center">
                    <span class="grid size-14 place-items-center rounded-full bg-creme-50 text-cacao-800">
                        <Icone nom="cadeau" class="size-7" />
                    </span>
                    <h2 class="mt-4 text-[1.55rem] leading-tight">Offrir une séance photo</h2>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-cacao-700">
                        Un bon cadeau pour une future maman, une naissance ou une famille, valable {{ conditions.validiteBonCadeau }}. Pour le commander, passez par la
                        page contact.
                    </p>
                    <div class="mt-auto pt-6">
                        <Bouton :href="route('contact', { objet: 'bon-cadeau' })" icone="cadeau">Me contacter</Bouton>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ce qui est inclus et zone de déplacement -->
    <section class="border-t border-creme-300 bg-creme-50 py-20 sm:py-28">
        <div class="conteneur grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <TitreSection surtitre="Inclus" titre="Ce qui est inclus dans chaque prestation" :centre="false" class="text-center lg:text-left" />
                <ul class="mt-8 space-y-4">
                    <li v-for="inclus in inclusPartout" :key="inclus" class="flex items-start gap-4 text-[1.02rem] text-cacao-700">
                        <Icone nom="coeur" class="mt-1 size-4 shrink-0 fill-poudre-300 text-poudre-400" />
                        {{ inclus }}
                    </li>
                </ul>
            </div>
            <div>
                <TitreSection surtitre="Déplacements" :titre="`Zone de déplacement gratuite autour de Chenôve et Dijon (${rayon})`" :centre="false" class="text-center lg:text-left" />
                <p class="texte-courant mt-8">
                    Basée à {{ site.commune }}, aux portes de Dijon, je me déplace sans frais supplémentaires sur {{ conditions.zone }} : chez vous, ou en extérieur dans un lieu
                    qui vous ressemble.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-28">
        <div class="conteneur max-w-3xl">
            <TitreSection surtitre="Questions fréquentes" titre="Réservation, paiement, photos" />
            <div class="mt-12">
                <Faq :questions="questions" />
            </div>
            <p class="mt-10 text-center">
                <Bouton :href="route('faq') + '#reservations-tarifs'" variante="lien">Toutes les questions sur les tarifs</Bouton>
            </p>
        </div>
    </section>

    <AppelReservation titre="Réservez votre séance" />
</template>
