import { ref } from 'vue';

// Choix du visiteur pour les cookies de Google (carte Google Maps du pied de page) : 'oui', 'non',
// ou null tant qu'il n'a pas répondu. Gardé 6 mois dans le navigateur (recommandation de la CNIL),
// puis redemandé. Lu seulement dans le navigateur (onMounted) : côté serveur, il reste null.
const CLE = 'consentement-google';
const DUREE = 1000 * 60 * 60 * 24 * 182;

const choix = ref(null);
const bandeauOuvert = ref(false);
let charge = false;

function lire() {
    if (charge) return;
    charge = true;

    try {
        const enregistre = JSON.parse(localStorage.getItem(CLE));

        if (enregistre && ['oui', 'non'].includes(enregistre.choix) && Date.now() - enregistre.date < DUREE) {
            choix.value = enregistre.choix;
        }
    } catch {
        // Stockage indisponible ou valeur illisible : la question sera posée.
    }

    bandeauOuvert.value = choix.value === null;
}

function repondre(reponse) {
    choix.value = reponse;
    bandeauOuvert.value = false;

    try {
        localStorage.setItem(CLE, JSON.stringify({ choix: reponse, date: Date.now() }));
    } catch {
        // Sans stockage, le choix vaut pour cette visite seulement.
    }
}

export function useConsentement() {
    return {
        choix,
        bandeauOuvert,
        lire,
        accepter: () => repondre('oui'),
        refuser: () => repondre('non'),
        // Lien « Gestion des cookies » du pied de page : le visiteur peut changer d'avis.
        rouvrir: () => (bandeauOuvert.value = true),
    };
}
