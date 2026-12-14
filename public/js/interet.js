// Attend que toute la structure HTML de la page soit chargée avant d'exécuter le script
document.addEventListener('DOMContentLoaded', function () {
    // Nombre maximum de centres d'intérêt sélectionnables
    const MAX_INTERETS = 5;

    // Récupère toutes les cases à cocher des centres d'intérêt
    const checkboxes = document.querySelectorAll('input[name="interets[]"]');
    const compteur = document.getElementById('compteurInterets');

    function majLimiteInterets() {

        // cases actuellement cochées
        const nbCoches = document.querySelectorAll('input[name="interets[]"]:checked').length;

        compteur.textContent = `${nbCoches} / ${MAX_INTERETS}`;

        // Parcourt toutes les cases à cocher
        checkboxes.forEach(cb => {
            // On n'agit que sur les cases NON cochées (pour laisser l'utilisateur décocher ses choix)
            if (!cb.checked) {
                // Désactive la case si le maximum est atteint, sinon la réactive
                cb.disabled = (nbCoches >= MAX_INTERETS);
            }
        });
    }

    // Déclenche la mise à jour à chaque fois qu'une case est cochée ou décochée
    checkboxes.forEach(cb => {
        cb.addEventListener('change', majLimiteInterets);
    });

    // Exécute la fonction dès le chargement (utile sur modifier-profil.php si 5 intérêts sont déjà pré-cochés)
    majLimiteInterets();
});