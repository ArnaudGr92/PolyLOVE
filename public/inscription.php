<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <form class="card w-100 p-3 p-sm-5"
          style="max-width: 550px;"
          action="action/traitementInscription.php"
          method="POST"
          onsubmit="
              if (document.getElementById('password').value !== document.getElementById('confirm').value) {
                  alert('Les deux mots de passe ne correspondent pas.');
                  return false;
              }
              return true;
          ">

        <!-- EN-TÊTE -->
        <div class="text-center mb-4">
            <a class="d-inline-flex align-items-center justify-content-center" href="index.html">
                <img src="images/logo.png" alt="PolyLOVE — Retour à l'accueil" width="170" class="img-fluid">
            </a>

            <h1 class="h2 fw-bolder mt-3 mb-1">Rejoins PolyL♥VE ♥</h1>
            <p class="text-muted-custom small mb-0">
                Fais connaissance avec la communauté Polytech !
            </p>
        </div>

        <!-- PRÉNOM ET NOM -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="prenom" class="form-label fw-semibold small">
                    Prénom
                </label>
                <input
                    id="prenom"
                    name="prenom"
                    type="text"
                    class="form-control"
                    autocomplete="given-name"
                    required
                >
            </div>

            <div class="col-md-6">
                <label for="nom" class="form-label fw-semibold small">
                    Nom
                </label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    class="form-control"
                    autocomplete="family-name"
                    required
                >
            </div>
        </div>

        <!-- NUMÉRO ÉTUDIANT -->
        <div class="mb-3">
            <label for="numero_etudiant" class="form-label fw-semibold small">
                Numéro étudiant
            </label>
            <input
                id="numero_etudiant"
                name="numero_etudiant"
                type="text"
                class="form-control"
                placeholder="23456789"
                inputmode="numeric"
                autocomplete="username"
                required
            >
        </div>

        <!-- DATE DE NAISSANCE ET GENRE -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="date_naissance" class="form-label fw-semibold small">
                    Date de naissance
                </label>
                <input
                    id="date_naissance"
                    name="date_naissance"
                    type="date"
                    class="form-control"
                    required
                >
            </div>

            <div class="col-md-6">
                <label for="genre" class="form-label fw-semibold small">
                    Genre
                </label>
                <select
                    id="genre"
                    name="genre"
                    class="form-select"
                    required
                >
                    <option value="">Choisir...</option>
                    <option value="femme">Femme</option>
                    <option value="homme">Homme</option>
                </select>
            </div>
        </div>

        <!-- ÉCOLE (ID correspondant à la table ecoles) -->
        <div class="mb-3">
            <label for="ecole_id" class="form-label fw-semibold small">
                École
            </label>
            <select
                id="ecole_id"
                name="ecole_id"
                class="form-select"
                required
            >
                <option value="">Choisir mon école</option>
                <option value="1">Polytech Angers</option>
                <option value="2">Polytech Annecy-Chambéry</option>
                <option value="3">Polytech Clermont</option>
                <option value="4">Polytech Dijon</option>
                <option value="5">Polytech Grenoble</option>
                <option value="6">Polytech Lille</option>
                <option value="7">Polytech Lyon</option>
                <option value="8">Polytech Marseille</option>
                <option value="9">Polytech Montpellier</option>
                <option value="10">Polytech Nancy</option>
                <option value="11">Polytech Nantes</option>
                <option value="12">Polytech Nice Sophia</option>
                <option value="13">Polytech Orléans</option>
                <option value="14">Polytech Paris-Saclay</option>
                <option value="15">Polytech Sorbonne</option>
                <option value="16">Polytech Tours</option>
            </select>
        </div>

        <!-- MOT DE PASSE -->
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">
                Mot de passe
            </label>
            <input
                id="password"
                name="password"
                type="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <div class="form-text text-muted-custom">
                8 caractères minimum.
            </div>
        </div>

        <!-- CONFIRMATION -->
        <div class="mb-4">
            <label for="confirm" class="form-label fw-semibold small">
                Confirmer le mot de passe
            </label>
            <input
                id="confirm"
                name="confirm"
                type="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <!-- VALIDATION -->
        <button type="submit" class="btn btn-pink w-100 py-2">
            Créer mon compte ♥
        </button>

        <!-- CONNEXION -->
        <p class="text-center mt-4 mb-0 small text-muted-custom">
            Déjà inscrit(e) ?
            <a href="connexion.php" class="text-pink fw-bold">
                Connexion
            </a>
        </p>
    </form>
</div>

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
                    <h4 class="fw-bold text-rose-vif mb-2">Création de compte impossible</h4>
                    <p class="mb-4">
                        <?php
                        if ($_GET['erreur'] === 'champs') {
                            echo "Merci de remplir tous les champs obligatoires.";
                        } else if ($_GET['erreur'] === 'existant') {
                            echo "Un compte avec ce numéro étudiant existe déjà.";
                        } 
                        else {
                            echo "Une erreur inconnue est survenue. Veuillez réessayer.";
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const maPopup = new bootstrap.Modal(document.getElementById('popupErreur'));
        maPopup.show();
    </script>
<?php endif; ?>




<!-- Bootstrap JS -->

</body>
</html>