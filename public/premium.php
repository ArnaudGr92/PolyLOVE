<?php
require_once __DIR__ . '/includes/verifUtilisateur.php';

$prenomUser = $_SESSION['prenom'] ?? '';
$nomUser = $_SESSION['nom'] ?? '';
$roleUser = $_SESSION['role'] ?? 'polyloveur';
$img_path = $_SESSION['path_img'] ?? '/images/anonymous_user.png';

$isPremium = (strtolower($roleUser) === 'polypremium');
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyPremium - PolyL♥VE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .premium-shell {
            max-width: 920px;
        }

        .pass-card {
            background: linear-gradient(135deg, #24122b 0%, #4b1d4a 55%, #b52b65 100%);
            color: #fff;
            border-radius: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .pass-card::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            top: -70px;
            right: -60px;
        }

        .plan-pill {
            border: 1px solid #e5d8e8;
            background: #fff;
            color: inherit;
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            text-align: left;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .plan-pill:hover {
            border-color: var(--pink, #e63973);
            transform: translateY(-1px);
        }

        .plan-pill.is-selected {
            border-color: var(--pink, #e63973);
            box-shadow: 0 0 0 2px rgba(230, 57, 115, 0.16);
            background: #fff9fb;
        }

        .perk-row {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid #f0e8f2;
        }

        .perk-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
    </style>
</head>

<body class="overflow-x-hidden">

    <div class="d-flex flex-column flex-md-row min-vh-100">

        <!-- BARRE LATÉRALE -->
        <?php require_once 'includes/sidebar.php'; ?>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <div class="container-xl premium-shell mx-auto">

                <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                    <div>
                        <h1 class="h2 fw-bolder mb-1">
                            Passe à <span class="text-pink">PolyPremium</span>
                        </h1>
                        <p class="text-muted-custom small mb-0">
                            Moins de limites, plus de rencontres dans le réseau Polytech.
                        </p>
                    </div>
                    <a href="profil.php">
                        <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Mon profil" class="avatar avatar-md">
                    </a>
                </header>

                <?php if ($isPremium): ?>
                    <div class="alert border rounded-4 p-4 mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3"
                        style="background-color: #fff6fa; border-color: #f3c6d8 !important;">
                        <div>
                            <strong class="d-block text-pink mb-1">💎 PolyPremium est actif sur ton compte</strong>
                            <span class="small text-muted-custom">
                                Tu bénéficies dès maintenant des PolyCœurs illimités et des options étendues.
                            </span>
                        </div>
                        <a href="accueil.php" class="btn btn-pink px-4 py-2">
                            Retour à Découvrir
                        </a>
                    </div>
                <?php else: ?>
                    <div class="row g-4 align-items-start">

                        <!-- GAUCHE : CARTE PASS ÉDITORIALE -->
                        <div class="col-lg-5">
                            <div class="pass-card p-4 shadow-sm mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="badge rounded-pill bg-white text-dark fw-semibold px-3 py-2">
                                        POLYTECH PASS
                                    </span>
                                    <span class="small opacity-75">Édition étudiante</span>
                                </div>

                                <div class="mb-4">
                                    <div class="small opacity-75">Formule sélectionnée</div>
                                    <div class="h4 fw-bold mb-1" id="previewPlanTitle">PolyPremium Mensuel</div>
                                    <div class="fs-5 fw-bolder" id="previewPlanPrice">4,99 € <span class="fs-6 fw-normal opacity-75">/ mois</span></div>
                                </div>

                                <div class="pt-3 border-top border-light border-opacity-25 d-flex justify-content-between align-items-center small">
                                    <span><?= htmlspecialchars(trim($prenomUser . ' ' . $nomUser) ?: 'Étudiant Polytech', ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="opacity-75" id="previewPlanMeta">Sans engagement</span>
                                </div>
                            </div>

                            <div class="card p-4 border-0 shadow-sm">
                                <h2 class="h6 fw-bold mb-2">Ce que ça change au quotidien</h2>
                                <div class="perk-row">
                                    <span>∞</span>
                                    <div class="small">
                                        <strong class="d-block">PolyCœurs illimités</strong>
                                        <span class="text-muted-custom">Plus de plafond quotidien de 5 cœurs sur l'accueil.</span>
                                    </div>
                                </div>
                                <div class="perk-row">
                                    <span>👀</span>
                                    <div class="small">
                                        <strong class="d-block">Qui t'a envoyé un cœur</strong>
                                        <span class="text-muted-custom">Accès direct aux profils qui ont déjà flashé sur toi.</span>
                                    </div>
                                </div>
                                <div class="perk-row">
                                    <span>🎛️</span>
                                    <div class="small">
                                        <strong class="d-block">Filtres campus & promo</strong>
                                        <span class="text-muted-custom">Cible plus facilement selon l'école, la ville ou l'année.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DROITE : CHOIX DE FORMULE & ACTIVATION -->
                        <div class="col-lg-7">
                            <div class="card p-4 p-md-5 border-0 shadow-sm">
                                <h2 class="h5 fw-bold mb-1">Choisis ta formule</h2>
                                <p class="text-muted-custom small mb-4">
                                    Activation immédiate sur ton compte étudiant.
                                </p>

                                <form action="action/traitementRole.php" method="POST" id="premiumForm">
                                    <div class="d-flex flex-column gap-3 mb-4">

                                        <button type="button"
                                            class="plan-pill is-selected d-flex justify-content-between align-items-center w-100"
                                            data-plan="mensuel"
                                            data-title="PolyPremium Mensuel"
                                            data-price="4,99 €"
                                            data-unit="/ mois"
                                            data-meta="Sans engagement">
                                            <div>
                                                <strong class="d-block">Mensuel</strong>
                                                <small class="text-muted-custom">Idéal pour tester sur un mois, résiliable à tout moment.</small>
                                            </div>
                                            <div class="text-end ms-3">
                                                <span class="fw-bolder text-pink fs-5">4,99 €</span>
                                                <small class="d-block text-muted-custom">/ mois</small>
                                            </div>
                                        </button>

                                        <button type="button"
                                            class="plan-pill d-flex justify-content-between align-items-center w-100"
                                            data-plan="semestre"
                                            data-title="Pack Semestre"
                                            data-price="17,99 €"
                                            data-unit="/ 6 mois"
                                            data-meta="Économise 40 % sur le semestre">
                                            <div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <strong>Pack Semestre</strong>
                                                    <span class="badge rounded-pill" style="background-color: var(--bg-tint, #fce7f3); color: var(--pink, #e63973);">
                                                        -40 %
                                                    </span>
                                                </div>
                                                <small class="text-muted-custom">Soit 2,99 € / mois pour toute la période académique.</small>
                                            </div>
                                            <div class="text-end ms-3">
                                                <span class="fw-bolder text-pink fs-5">17,99 €</span>
                                                <small class="d-block text-muted-custom">/ 6 mois</small>
                                            </div>
                                        </button>

                                    </div>

                                    <input type="hidden" name="formule" id="formuleInput" value="mensuel">

                                    <div class="d-flex flex-column flex-sm-row gap-3 align-items-sm-center justify-content-between pt-2">
                                        <span class="small text-muted-custom">
                                            Formule gratuite actuelle : 5 PolyCœurs / jour
                                        </span>
                                        <button type="submit" class="btn btn-pink px-4 py-2 fw-semibold">
                                            Activer PolyPremium ♥
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                <?php endif; ?>

            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
    </script>
</body>

</html>