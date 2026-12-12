<?php
    session_start();

    if (!isset($_SESSION['numero_etudiant']) || !isset($_SESSION['role']) || !isset($_SESSION['prenom']) || !isset($_SESSION['nom'])) {
        header('Location: connexion.php');
        exit;
    }

    $roleUser = $_SESSION['role'];

    $host = 'db';
    $user = "app_user";
    $pass = "app_password";
    $base = "polymatch";

    $bdd = mysqli_connect($host, $user, $pass, $base);
    if (!$bdd) {
        die('Echec de connexion au serveur de base de données:' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
    }

    mysqli_set_charset($bdd, "utf8mb4");

    $query = "SELECT utilisateurs.*, ecoles.nom AS ecole_nom 
            FROM utilisateurs 
            JOIN ecoles ON utilisateurs.ecole_id = ecoles.id 
            WHERE numero_etudiant = '" . mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']) . "'";

    $result = mysqli_query($bdd, $query);
    if ($result === false) {
        die("Erreur SQL : " . htmlspecialchars(mysqli_error($bdd), ENT_QUOTES, "UTF-8"));
    }

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $dateNaissanceUser = $user['date_naissance'] ?? 'Non renseignée';
        $villeUser = $user['ville'] ?? 'Non renseignée';
        $ecoleUser = $user['ecole_nom'] ?? 'Non renseignée';
        $filiereUser = $user['filiere'] ?? 'Non renseignée';
        $promoUser = $user['promo'] ?? 'Non renseignée';
        $genreRechercheUser = $user['genre_recherche'] ?? 'Non renseignée';
        $genreUser = $user['genre'] ?? 'Non renseignée';
        $derniereModificationUser = $user['updated_at'] ?? 'Non renseignée';
        $bioUser = $user['bio'] ?? 'Non renseignée';
        $prenomUser = $user['prenom'];
        $nomUser = $user['nom'];
        $img_path =  $user['photo_profil'];
        $estComplet = $user['est_complet'] ?? false;
    } else {
        die("Utilisateur non trouvé.");
    }
    
    $_SESSION['prenom'] = $prenomUser;
    $_SESSION['nom'] = $nomUser;
    $_SESSION['path_img'] = $img_path;
    $_SESSION['est_complet'] = $estComplet;

    if (!empty($user['photo_profil'])) {
        $_SESSION['path_img'] = '/uploads/profils/' . $user['photo_profil'];
    } else {
        $_SESSION['path_img'] = '/images/anonymous_user.png';
    }
    $img_path = $_SESSION['path_img'];
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyLove</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body class="overflow-x-hidden">

    <div class="d-flex flex-column flex-md-row min-vh-100">

        <!-- BARRE LATÉRALE -->
        <aside class="sidebar d-flex flex-column p-3 p-md-4 sticky-md-top vh-md-100">
            <div class="mb-4 px-2">
                <a href="index.html" class="d-inline-block">
                    <img src="images/logo.png" alt="Logo PolyLOVE" width="160">
                </a>
                <small class="d-block text-muted-custom mt-1">La rencontre entre Polytech</small>
            </div>

            <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
                Menu principal
            </p>

            <nav class="nav flex-row flex-md-column gap-1 mb-md-4 overflow-x-auto flex-nowrap">
                <a href="accueil.php" class="nav-link  d-flex align-items-center gap-2 px-3 py-2">
                    <span>🏠</span> <span>Accueil</span>
                </a>
                <a href="#decouvrir" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>🔎</span> <span>Découvrir</span>
                </a>
                <a href="polycoeurs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>❤️</span> <span>Mes PolyCœurs</span>
                </a>
                <a href="matchs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💞</span> <span>Mes PolyMatchs</span>
                </a>
                <a href="messages.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💬</span> <span>Messages</span>
                </a>
            </nav>

            <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
                Mon espace
            </p>

            <nav class="nav flex-row flex-md-column gap-1 overflow-x-auto flex-nowrap">
                <a href="profil.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
                    <span>👤</span> <span>Mon profil</span>
                </a>
                <a href="modifier-profil.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>⚙️</span> <span>Paramètres</span>
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top d-none d-md-block">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Photo de profil" class="avatar avatar-sm">
                    <div>
                        <strong class="d-block small"><?= trim($prenomUser . ' ' . $nomUser) ?: 'Mon compte' ?></strong>
                        <span class="text-muted-custom" style="font-size: 11px;"><?= $roleUser ?></span>
                    </div>
                </div>
                <a href="action/deconnexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                    ↪ Déconnexion
                </a>
            </div>
        </aside>


        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                <div>
                    <h1 class="h2 fw-bolder mb-1">Mon profil <span class="text-pink">👤</span></h1>
                    <p class="text-muted-custom small mb-0">Voici comment les autres PolyLoveurs peuvent te découvrir.</p>
                </div>
                <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Mon profil" class="avatar avatar-md">
            </header>

            <div class="card profile-card border-0 rounded-4 p-4 p-md-5 mx-auto">

                <!-- 1. EN-TÊTE : Photo ronde + Nom Prénom | Bouton à droite -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 pb-4 border-bottom border-pink-subtle">
                    <div class="d-flex align-items-center gap-3">
                        <img src="/images/logo.png" alt="Photo de profil" height="88" class="profile-avatar rounded-circle">
                        <div>
                            <h2 class="h4 fw-bold text-prune mb-1"><?= htmlspecialchars($prenomUser . ' ' . $nomUser, ENT_QUOTES, 'UTF-8') ?: 'Nom Prénom' ?></h2>
                            <span class="badge bg-rose-clair text-rose-vif rounded-pill px-3 py-1 fw-semibold">
                                PolyLoveur
                            </span>
                        </div>
                    </div>

                    <a href="modifier-profil.php" class="btn btn-polylove rounded-pill px-4 py-2 fw-semibold">
                        ✏️ Modifier le profil
                    </a>
                </div>

                <!-- 2. CORPS EN 2 COLONNES ÉQUILIBRÉES -->
                <div class="row g-4 pt-4">

                    <!-- Colonne gauche : À propos de moi + Mes centres d'intérêts -->
                    <div class="col-12 col-md-6 d-flex flex-column">
                        <div class="pb-4 mb-4 border-bottom border-pink-subtle">
                            <h3 class="section-label mb-2">À propos de moi</h3>
                            <p class="text-prune mb-0 lh-base">
                                <?php echo nl2br(htmlspecialchars($bioUser, ENT_QUOTES, 'UTF-8')); ?>
                            </p>
                        </div>

                        <div>
                            <h3 class="section-label mb-3">Mes centres d'intérêts</h3>
                            <div class="d-flex flex-column align-items-start gap-2">
                                <?php
                                $requete = "SELECT i.intitule, i.icone 
                                FROM utilisateur_interets 
                                JOIN interets i ON i.id = utilisateur_interets.interet_id 
                                WHERE utilisateur_numero = '" . mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']) . "'";
                                $resultat = mysqli_query($bdd, $requete);

                                if ($resultat && mysqli_num_rows($resultat) > 0) {
                                    while ($interet = mysqli_fetch_assoc($resultat)) {
                                        echo '<span class="interest-pill">'
                                            . htmlspecialchars($interet['icone'], ENT_QUOTES, 'UTF-8') . ' '
                                            . htmlspecialchars($interet['intitule'], ENT_QUOTES, 'UTF-8')
                                            . '</span>';
                                    }
                                    mysqli_free_result($resultat);
                                } else {
                                    echo '<span class="text-muted-custom">Aucun centre d\'intérêt renseigné.</span>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne droite : Encadré Informations -->
                    <div class="col-12 col-md-6">
                        <div class="info-box rounded-4 p-3 p-md-4 h-100">
                            <h3 class="section-label mb-3">Informations</h3>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">🎂 Date de naissance</span>
                                    <strong class="text-prune"><?= htmlspecialchars($dateNaissanceUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📍 Ville</span>
                                    <strong class="text-prune"><?= htmlspecialchars($villeUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">🎓 École</span>
                                    <strong class="text-prune"><?= htmlspecialchars($ecoleUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📚 Spécialité</span>
                                    <strong class="text-prune"><?= htmlspecialchars($filiereUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📚 Promo</span>
                                    <strong class="text-prune"><?= htmlspecialchars($promoUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center pt-1">
                                    <span class="text-prune opacity-75">💓 Genre</span>
                                    <strong class="text-rose-vif"><?= htmlspecialchars($genreUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center pt-1">
                                    <span class="text-prune opacity-75">💞 Genre recherché</span>
                                    <strong class="text-rose-vif"><?= htmlspecialchars($genreRechercheUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- 3. PIED DE CARD : Dernière modification -->
                <div class="mt-4 pt-3 border-top border-pink-subtle text-end">
                    <small class="text-prune opacity-50">Dernière modification : <?= htmlspecialchars($derniereModificationUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></small>
                </div>

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'profil'): ?>
        <!-- Structure de la popup de succès -->
        <div class="modal fade" id="popupSuccess" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-fond text-prune border-0 rounded-4 shadow p-3 text-center">

                    <div class="modal-header border-0 justify-content-end pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body pt-0">
                        <div class="display-5 text-rose-vif mb-2">♥</div>
                        <h4 class="fw-bold text-rose-vif mb-2">Profil mis à jour !</h4>
                        <p class="mb-4">
                            Ton profil a bien été mis à jour.
                        </p>
                        <button type="button" class="btn bg-rose-vif text-fond fw-semibold rounded-pill px-4" data-bs-dismiss="modal">
                            Continuer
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
                        <h4 class="fw-bold text-rose-vif mb-2">Modification échouée</h4>
                        <p class="mb-4">
                            <?php
                            if ($_GET['erreur'] === 'champs') {
                                echo "Des champs obligatoires sont manquants. Merci de remplir tous les champs.";
                            } else {
                                echo "Une erreur est survenue lors de la modification de ton profil.";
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



</body>

</html>