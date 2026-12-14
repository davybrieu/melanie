<script setup>
import { computed } from 'vue';
import { useConsentement } from '../composables/useConsentement';
import { useSite } from '../composables/useSite';
import Icone from './Icone.vue';

// Carte Google Maps du pied de page. Google y dépose des cookies : elle ne se charge qu'après
// l'accord du visiteur (BandeauCookies.vue). Sinon, l'adresse s'affiche à sa place.
const site = useSite();
const { choix, accepter } = useConsentement();

const lieu = computed(() => `${site.value.nom}, ${site.value.adresse}, ${site.value.code_postal} ${site.value.commune}`);
const source = computed(() => `https://maps.google.com/maps?q=${encodeURIComponent(lieu.value)}&hl=fr&z=15&output=embed`);
</script>

<template>
    <div class="h-64 overflow-hidden rounded-2xl border border-creme-300 bg-creme-100 sm:h-72">
        <iframe
            v-if="choix === 'oui'"
            :src="source"
            :title="`Carte Google Maps : ${lieu}`"
            class="size-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
        <div v-else class="flex size-full flex-col items-center justify-center gap-3 px-6 text-center">
            <Icone nom="localisation" class="size-8 text-or-500" />
            <p class="text-[0.95rem] text-cacao-700">{{ site.adresse }}, {{ site.code_postal }} {{ site.commune }}</p>
            <p class="max-w-sm text-xs text-taupe-500">
                La carte Google Maps s’affiche si vous acceptez ses cookies.
                <button type="button" class="underline hover:text-cacao-800" @click="accepter">Accepter</button>
            </p>
        </div>
    </div>
</template>
