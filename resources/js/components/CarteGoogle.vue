<script setup>
import { computed, ref } from 'vue';
import { useSite } from '../composables/useSite';
import Icone from './Icone.vue';

// Carte Google Maps du pied de page. Google dépose des cookies dès que la carte se charge : elle
// ne se charge donc qu'après un clic du visiteur, qui vaut consentement (CNIL). Le pied de page
// restant en place d'une page à l'autre (layout Inertia), la carte reste affichée pendant la visite.
const site = useSite();
const affichee = ref(false);

const lieu = computed(() => `${site.value.nom}, ${site.value.adresse}, ${site.value.code_postal} ${site.value.commune}`);
const source = computed(() => `https://maps.google.com/maps?q=${encodeURIComponent(lieu.value)}&hl=fr&z=15&output=embed`);
</script>

<template>
    <div class="relative h-64 overflow-hidden rounded-2xl border border-creme-300 bg-creme-100 sm:h-72">
        <iframe
            v-if="affichee"
            :src="source"
            :title="`Carte Google Maps : ${lieu}`"
            class="size-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
        <div v-else class="flex size-full flex-col items-center justify-center gap-4 px-6 text-center">
            <span class="grid size-14 place-items-center rounded-full bg-poudre-100 text-cacao-800">
                <Icone nom="localisation" class="size-7" />
            </span>
            <p class="text-[0.95rem] text-cacao-700">{{ site.adresse }}, {{ site.code_postal }} {{ site.commune }}</p>
            <button
                type="button"
                class="rounded-full bg-cacao-800 px-6 py-3 text-[0.72rem] tracking-[0.22em] text-creme-50 uppercase transition-colors hover:bg-brique"
                @click="affichee = true"
            >
                Afficher la carte
            </button>
            <p class="max-w-sm text-xs text-taupe-500">La carte est fournie par Google, qui dépose des cookies à son affichage.</p>
        </div>
    </div>
</template>
