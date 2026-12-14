<script setup>
import { computed } from 'vue';
import { useSite } from '../composables/useSite';

// Carte Google Maps du pied de page, affichée directement (choix de décembre 2026). Chargée à
// l'approche (loading="lazy") : rien n'est demandé à Google tant que le pied de page est loin.
// Google peut déposer des cookies à son affichage : la politique de confidentialité le dit.
const site = useSite();

const lieu = computed(() => `${site.value.nom}, ${site.value.adresse}, ${site.value.code_postal} ${site.value.commune}`);
const source = computed(() => `https://maps.google.com/maps?q=${encodeURIComponent(lieu.value)}&hl=fr&z=15&output=embed`);
</script>

<template>
    <div class="h-64 overflow-hidden rounded-2xl border border-creme-300 bg-creme-100 sm:h-72">
        <iframe
            :src="source"
            :title="`Carte Google Maps : ${lieu}`"
            class="size-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
    </div>
</template>
