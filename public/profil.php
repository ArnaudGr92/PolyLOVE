<?php
    require_once __DIR__ . '/includes/verifUtilisateur.php';
    require_once __DIR__ . "/includes/bdd.php";

    $numero_etudiant = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);

    //Selectionne l'utilisateur et son école
    $query = "SELECT utilisateurs.*, ecoles.nom AS ecole_nom 
            FROM utilisateurs 
            JOIN ecoles ON utilisateurs.ecole_id = ecoles.id 
            WHERE numero_etudiant = '" . $numero_etudiant . "'";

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
        
        $img_path = !empty($user['photo_profil'])
            ? '/uploads/profils/' . $user['photo_profil']
            : '/images/anonymous_user.png';
        
        $estComplet = $user['est_complet'] ?? false;
    
    } else {
        die("Utilisateur non trouvé.");
    }
    
    //actualise la session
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
        <?php require_once 'includes/sidebar.php'; ?>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <div class="container-xl">
            <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2">
                <div>
                    <h1 class="h2 fw-bolder mb-1">Mon profil <span class="text-pink">👤</span></h1>
                    <p class="text-muted-custom small mb-0">Voici comment les autres PolyLoveurs peuvent te découvrir.</p>
                </div>
                <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Photo de profil de <?= htmlspecialchars(trim(($prenomUser ?? '') . ' ' . ($nomUser ?? '')) ?: 'mon compte', ENT_QUOTES, 'UTF-8') ?>" class="avatar avatar-md flex-shrink-0">
            </header>

            <div class="card profile-card border-0 rounded-4 p-3 p-sm-4 p-md-5 mx-auto">

                <!-- 1. EN-TÊTE : Photo ronde + Nom Prénom | Bouton à droite -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 pb-4 border-bottom border-pink-subtle">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>" alt="Photo de profil de <?= htmlspecialchars(trim(($prenomUser ?? '') . ' ' . ($nomUser ?? '')) ?: 'mon compte', ENT_QUOTES, 'UTF-8') ?>" width="88" height="88" class="profile-avatar rounded-circle object-fit-cover flex-shrink-0">
                        <div>
                            <h2 class="h4 fw-bold text-prune mb-1"><?= htmlspecialchars($prenomUser . ' ' . $nomUser, ENT_QUOTES, 'UTF-8') ?: 'Nom Prénom' ?></h2>
                            <span class="badge bg-rose-clair text-rose-vif rounded-pill px-3 py-1 fw-semibold">
                                PolyLoveur
                            </span>
                        </div>
                    </div>

                    <a href="modifier-profil.php" class="btn btn-polylove rounded-pill px-4 py-2 fw-semibold align-self-stretch align-self-sm-center text-center">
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
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">🎂 Date de naissance</span>
                                    <strong class="text-prune text-sm-end text-break"><?= htmlspecialchars($dateNaissanceUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📍 Ville</span>
                                    <strong class="text-prune text-sm-end text-break"><?= htmlspecialchars($villeUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">🎓 École</span>
                                    <strong class="text-prune text-sm-end text-break"><?= htmlspecialchars($ecoleUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📚 Spécialité</span>
                                    <strong class="text-prune text-sm-end text-break"><?= htmlspecialchars($filiereUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom border-pink-subtle">
                                    <span class="text-prune opacity-75">📚 Promo</span>
                                    <strong class="text-prune text-sm-end text-break"><?= htmlspecialchars($promoUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                                    <span class="text-prune opacity-75">💓 Genre</span>
                                    <strong class="text-rose-vif text-sm-end text-break"><?= htmlspecialchars($genreUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                                <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                                    <span class="text-prune opacity-75">💞 Genre recherché</span>
                                    <strong class="text-rose-vif text-sm-end text-break"><?= htmlspecialchars($genreRechercheUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- 3. PIED DE CARD : Dernière modification -->
                <div class="mt-4 pt-3 border-top border-pink-subtle text-start text-sm-end">
                    <small class="text-prune opacity-50">Dernière modification : <?= htmlspecialchars($derniereModificationUser, ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></small>
                </div>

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
                            } elseif ($_GET['erreur'] === 'photo') {
                                echo "La photo doit être au format JPG, PNG ou WebP et ne pas dépasser 2 Mo.";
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