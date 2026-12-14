<script setup>
import { Link } from '@inertiajs/vue3';
import { inject, onMounted } from 'vue';
import { useConsentement } from '../composables/useConsentement';

// Bandeau léger, seulement pour la carte Google Maps (seul service qui demande un consentement).
// Accepter et Refuser ont le même poids, comme le demande la CNIL.
const route = inject('route');
const { bandeauOuvert, lire, accepter, refuser } = useConsentement();

onMounted(lire);
</script>

<template>
    <div
        v-if="bandeauOuvert"
        role="region"
        aria-label="Cookies"
        class="fixed inset-x-3 bottom-[calc(4.25rem+env(safe-area-inset-bottom))] z-40 rounded-2xl border border-creme-300 bg-creme-50 p-4 shadow-[0_18px_40px_-20px_rgba(46,33,26,0.45)] sm:inset-x-auto sm:bottom-5 sm:left-5 sm:max-w-sm"
    >
        <p class="text-[0.88rem] leading-snug text-cacao-700">
            La carte Google Maps du site dépose des cookies de Google. Les acceptez-vous ?
            <Link :href="route('confidentialite')" class="underline hover:text-brique">En savoir plus</Link>
        </p>
        <div class="mt-3 flex gap-2">
            <button type="button" class="flex-1 rounded-full border border-cacao-800 px-4 py-2 text-[0.72rem] tracking-[0.18em] text-cacao-800 uppercase transition-colors hover:bg-creme-200" @click="refuser">
                Refuser
            </button>
            <button type="button" class="flex-1 rounded-full border border-cacao-800 bg-cacao-800 px-4 py-2 text-[0.72rem] tracking-[0.18em] text-creme-50 uppercase transition-colors hover:bg-brique" @click="accepter">
                Accepter
            </button>
        </div>
    </div>
</template>
