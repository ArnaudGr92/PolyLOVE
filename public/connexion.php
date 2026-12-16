<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <form class="card w-100 p-3 p-sm-5"
          style="max-width: 450px;" method="POST"
          action="action/traitementConnexion.php">

        <!-- EN-TÊTE -->
        <div class="text-center mb-4">
            <a class="d-inline-flex align-items-center justify-content-center" href="index.html">
                <img src="images/logo.png" alt="PolyLOVE — Retour à l'accueil" width="170" class="img-fluid">
            </a>

            <h1 class="h2 fw-bolder mt-4 mb-1">Bienvenue ! ♥</h1>
            <p class="text-muted-custom small mb-0">
                Connecte-toi à ton espace PolyL♥VE.
            </p>
        </div>

        <!-- NUMÉRO ÉTUDIANT -->
        <div class="mb-3">
            <label for="num_etudiant" class="form-label fw-semibold small">
                Numéro étudiant
            </label>
            <input
                type="text"
                class="form-control"
                id="num_etudiant"
                name="num_etudiant"
                placeholder="23456789"
                inputmode="numeric"
                autocomplete="username"
                required
            >
        </div>

        <!-- MOT DE PASSE -->
        <div class="mb-2">
            <label for="password" class="form-label fw-semibold small">
                Mot de passe
            </label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Ton mot de passe"
                autocomplete="current-password"
                required
            >
        </div>

        <!-- MOT DE PASSE OUBLIÉ -->
        <div class="text-end mb-4">
            <a href="#" class="text-pink small fw-semibold">
                Mot de passe oublié ?
            </a>
        </div>

        <!-- CONNEXION -->
        <button type="submit" class="btn btn-pink w-100 py-2">
            Se connecter ♥
        </button>

        <!-- INSCRIPTION -->
        <p class="text-center mt-4 mb-0 small text-muted-custom">
            Pas encore de compte ?
            <a href="inscription.php" class="text-pink fw-bold">
                Inscris-toi !
            </a>
        </p>

        <!-- RETOUR -->
        <p class="text-center mt-3 mb-0">
            <a href="index.html" class="text-muted-custom small">
                ← Retour à l'accueil
            </a>
        </p>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<?php if (isset($_GET['erreur'])): ?>
    <!-- 2. Structure de la popup centrée -->
    <div class="modal fade" id="popupErreur" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-fond text-prune border-0 rounded-4 shadow p-3 text-center">
                
                <div class="modal-header border-0 justify-content-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body pt-0">
                    <div class="display-5 text-rose-vif mb-2">✕</div>
                    <h4 class="fw-bold text-rose-vif mb-2">Connexion impossible</h4>
                    <p class="mb-4">
                        <?php
                        if ($_GET['erreur'] === 'champs') {
                            echo "Merci de remplir ton numéro étudiant et ton mot de passe.";
                        } else {
                            echo "Numéro étudiant ou mot de passe incorrect.";
                        }
                        ?>
                    </p>
                    <button type="button" class="btn bg-rose-vif text-fond fw-semibold rounded-pill px-4" data-bs-dismiss="modal">
                        Réessayer
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. Ouverture automatique de la popup -->
    <script>
        const maPopup = new bootstrap.Modal(document.getElementById('popupErreur'));
        maPopup.show();
    </script>
<?php endif; ?>


<?php if (isset($_GET['success']) && $_GET['success'] === 'inscription'): ?>
    <!-- Structure de la popup de succès -->
    <div class="modal fade" id="popupSuccess" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-fond text-prune border-0 rounded-4 shadow p-3 text-center">
                
                <div class="modal-header border-0 justify-content-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body pt-0">
                    <div class="display-5 text-rose-vif mb-2">♥</div>
                    <h4 class="fw-bold text-rose-vif mb-2">Inscription réussie !</h4>
                    <p class="mb-4">
                        Ton compte <strong>PolyL♥VE</strong> a bien été créé. Tu peux maintenant te connecter.
                    </p>
                    <button type="button" class="btn bg-rose-vif text-fond fw-semibold rounded-pill px-4" data-bs-dismiss="modal">
                        Se connecter
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Ouverture automatique de la popup -->
    <script>
        const popupSuccess = new bootstrap.Modal(document.getElementById('popupSuccess'));
        popupSuccess.show();
    </script>
<?php endif; ?>
</body>
</html>