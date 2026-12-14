<script setup>
import { computed, inject } from 'vue';
import AppelReservation from '../components/AppelReservation.vue';
import Bouton from '../components/Bouton.vue';
import CarteTarif from '../components/CarteTarif.vue';
import EnTetePage from '../components/EnTetePage.vue';
import Galerie from '../components/Galerie.vue';
import Icone from '../components/Icone.vue';
import PlusDePhotos from '../components/PlusDePhotos.vue';
import SectionFaq from '../components/SectionFaq.vue';
import Seo from '../components/Seo.vue';
import TitreSection from '../components/TitreSection.vue';
import { useSite } from '../composables/useSite';
import { communesCitees, conditions } from '../data/conditions';
import { faqFamille } from '../data/faq';
import { euros, seances } from '../data/seances';
import { serviceJsonLd } from '../data/seo';

defineProps({
    photos: { type: Object, required: true },
});

const route = inject('route');
const site = useSite();
const seance = seances.famille;

const description = `Des photos de famille spontanées et lumineuses à Dijon et Chenôve. Séance photo bébé, enfant et fratrie en extérieur ou à la maison dès ${euros(seance.prix)}.`;

// Pas de FAQPage ici : les questions sont balisées une seule fois, sur la page FAQ.
const jsonLd = computed(() => serviceJsonLd(site.value, route, seance));


const moments = [
    { icone: 'famille', titre: 'La famille au complet', texte: 'Tout le monde réuni, pour la photo que l’on encadre dans le salon.' },
    { icone: 'coeurs', titre: 'Parents & enfants', texte: 'Maman et sa fille, papa et son fils, les complicités de chacun.' },
    { icone: 'brin', titre: 'La fratrie', texte: 'Les grands qui veillent sur les petits, les chamailleries et les fous rires.' },
    { icone: 'appareil', titre: 'Des portraits de chacun', texte: 'Un joli portrait de chaque membre de la famille, parents compris.' },
    { icone: 'soleil', titre: 'Des jeux', texte: 'Courses, chatouilles, envols dans les bras : les jeux font naître les vrais sourires.' },
    { icone: 'coeur', titre: 'Des câlins', texte: 'Les bras qui se serrent, les bisous dans le cou, la tendresse du quotidien.' },
    { icone: 'image', titre: 'Des moments spontanés', texte: 'Ceux que l’on ne prévoit pas, et que l’on regarde avec le plus d’émotion.' },
];
</script>

<template>
    <Seo titre="Photographe Famille Dijon | Mélanie Photographie" :description="description" :json-ld="jsonLd" />

    <EnTetePage
        :fil="[{ libelle: 'Famille' }]"
        surtitre="Séance photo famille à Dijon"
        titre="Photographe famille à Dijon : des souvenirs naturels et vivants"
        :manuscrit="seance.accroche"
        :photo="photos.hero"
        libelle-photo="Photo famille principale"
    >
        <p class="texte-courant mx-auto mt-7 max-w-xl lg:mx-0">
            Les enfants grandissent à toute vitesse, et les photos de famille sont souvent celles où il manque quelqu’un : vous, derrière l’appareil. Offrez-vous un vrai moment ensemble, à Dijon ou dans ses alentours, et laissez-moi garder la trace de votre famille telle qu’elle est aujourd’hui.
        </p>
        <div class="mt-9 flex flex-wrap justify-center gap-4 lg:justify-start">
            <Bouton :href="route('contact', { seance: 'famille' })">Réserver ma séance</Bouton>
        </div>
    </EnTetePage>

    <!-- L'expérience -->
    <section class="bg-creme-50 py-20 sm:py-28">
        <div class="conteneur">
            <div class="mx-auto max-w-3xl text-center">
                <TitreSection surtitre="L’expérience" titre="Des séances photo sans poses figées, au rythme de vos enfants" />
                <div class="texte-courant mt-8 space-y-4">
                    <p>Oubliez les « Souris ! » et les rangs d’oignons. Pendant une séance famille, personne n’a besoin de rester sage : les enfants courent, sautent dans les flaques, font les pitres… et c’est exactement ce que j’ai envie de photographier.</p>
                    <p>Nous commençons par quelques photos tous ensemble, le temps que chacun prenne ses marques. Puis je vous propose des petits jeux et des moments complices : une course, une histoire chuchotée, un câlin géant. Je vous guide sans rien figer, pour que les émotions restent vraies.</p>
                    <p>Et vous, les parents ? Vous profitez. Pas besoin de gérer la photo : je m’occupe de tout, vous n’avez qu’à être ensemble.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ce que nous allons photographier -->
    <section class="py-20 sm:py-28">
        <div class="conteneur">
            <TitreSection surtitre="Au programme" titre="Ce que nous allons photographier" manuscrit="Votre tribu, votre histoire" />
            <ul class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <li
                    v-for="(moment, i) in moments"
                    :key="moment.titre"
                    class="rounded-2xl border border-creme-300 bg-creme-50 p-7"
                    :class="i === moments.length - 1 ? 'sm:col-span-2 lg:col-span-1' : ''"
                >
                    <span class="grid size-12 place-items-center rounded-full bg-poudre-100 text-cacao-800">
                        <Icone :nom="moment.icone" class="size-6" />
                    </span>
                    <h3 class="mt-5 text-xl">{{ moment.titre }}</h3>
                    <p class="mt-2 text-[0.95rem] leading-relaxed text-cacao-700">{{ moment.texte }}</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Où -->
    <section class="border-y border-creme-300 bg-creme-200/60 py-20 sm:py-28">
        <div class="conteneur">
            <TitreSection surtitre="Où ?" titre="Les plus beaux lieux pour un shooting famille autour de Dijon" />
            <div class="mt-12 grid gap-5 lg:grid-cols-3">
                <article class="rounded-2xl bg-creme-50 p-8 sm:p-10">
                    <Icone nom="soleil" class="size-9 text-or-500" />
                    <h3 class="mt-5 text-2xl">Balade photo au Plateau de Chenôve et dans les vignes</h3>
                    <p class="texte-courant mt-3">
                        Les hauteurs du Plateau de Chenôve et les vignes de la Côte de Nuits offrent de grands espaces et une vue dégagée : les enfants ont de la place pour courir, et la lumière douce de fin de journée donne des images chaleureuses.
                    </p>
                </article>
                <article class="rounded-2xl bg-creme-50 p-8 sm:p-10">
                    <Icone nom="brin" class="size-9 text-or-500" />
                    <h3 class="mt-5 text-2xl">Séance en plein air au Parc de la Colombière ou au Jardin Darcy</h3>
                    <p class="texte-courant mt-3">
                        En plein cœur de Dijon, le Parc de la Colombière et le Jardin Darcy mêlent allées ombragées et beaux arbres. Un parc, un champ, une forêt, un bord d’eau : nous pouvons aussi choisir ensemble un autre lieu qui vous ressemble.
                    </p>
                </article>
                <article class="rounded-2xl bg-creme-50 p-8 sm:p-10">
                    <Icone nom="maison" class="size-9 text-or-500" />
                    <h3 class="mt-5 text-2xl">Séance cocooning à votre domicile</h3>
                    <p class="texte-courant mt-3">
                        Chez vous, dans votre cocon : batailles de coussins, histoires sur le lit, petit-déjeuner en pyjama… Des images intimes et pleines de vie, idéales avec un bébé ou quand la météo n’est pas de la partie.
                    </p>
                </article>
            </div>
            <p class="texte-courant mx-auto mt-10 max-w-2xl text-center">Je me déplace sur {{ conditions.zone }} : {{ communesCitees }}</p>
        </div>
    </section>

    <!-- Tarif -->
    <section id="tarif" class="py-20 sm:py-28">
        <div class="conteneur max-w-4xl">
            <TitreSection surtitre="Mes offres" coeurs :titre="`Formule et tarif de votre séance photo famille (${euros(seance.prix)})`" />
            <div class="mt-12">
                <CarteTarif :offre="seance" />
            </div>
            <p class="mt-8 text-center">
                <Bouton :href="route('tarifs')" variante="lien">Tous les tarifs</Bouton>
            </p>
        </div>
    </section>

    <!-- Galerie -->
    <section class="bg-creme-50 py-20 sm:py-28">
        <div class="conteneur">
            <TitreSection surtitre="Galerie" titre="Quelques séances famille" manuscrit="Des souvenirs qui vous ressemblent" />
            <div class="mt-12">
                <Galerie :photos="photos.galerie" libelle="Photo famille" />
            </div>
            <PlusDePhotos categorie="famille" nom="famille" :autres="photos.autres" />
        </div>
    </section>

    <SectionFaq titre="Vos questions sur la séance famille" :questions="faqFamille" ancre="famille" />

    <AppelReservation seance="famille" titre="Envie de photos qui vous ressemblent ?" />
</template>
