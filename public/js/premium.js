// 1. Sélection des éléments du DOM à manipuler
const pills = document.querySelectorAll('.plan-pill'); // Tous les boutons de formules (Mensuel, Semestre...)
const formuleInput = document.getElementById('formuleInput'); // Champ caché <input type="hidden"> envoyé en POST
const previewTitle = document.getElementById('previewPlanTitle'); // Titre de la formule dans la carte d'aperçu
const previewPrice = document.getElementById('previewPlanPrice'); // Prix affiché dans la carte d'aperçu
const previewMeta = document.getElementById('previewPlanMeta'); // Mention complémentaire (ex. "Sans engagement")

// 2. Ajout d'un écouteur de clic sur chaque bouton de formule
pills.forEach((pill) => {
    pill.addEventListener('click', () => {

        // 3. Mise à jour visuelle du bouton actif :
        // On retire la bordure active de tous les boutons, puis on l'applique uniquement à celui cliqué
        pills.forEach((p) => p.classList.remove('is-selected'));
        pill.classList.add('is-selected');

        // 4. Mise à jour du formulaire et de l'aperçu via les attributs data-* du bouton cliqué
        formuleInput.value = pill.dataset.plan; // Stocke "mensuel" ou "semestre" pour PHP
        previewTitle.textContent = pill.dataset.title; // Remplace le titre en texte brut
        previewPrice.innerHTML = `${pill.dataset.price} <span class="fs-6 fw-normal opacity-75">${pill.dataset.unit}</span>`; // Injecte le prix + la balise <span> de l'unité
        previewMeta.textContent = pill.dataset.meta; // Remplace la mention en bas de carte
    });
});