<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: connexion.php');
    exit;
}

function calculerAge(?string $dateNaissance): ?int
{
    if (empty($dateNaissance) || $dateNaissance === '0000-00-00') {
        return null;
    }
    try {
        $dob = new DateTime($dateNaissance);
        $now = new DateTime();
        if ($dob > $now) {
            return null;
        }
        return $dob->diff($now)->y;
    } catch (Exception $e) {
        return null;
    }
}

// BDD connexion
$host = 'db';
$user = 'app_user';
$pass = 'app_password';
$base = 'polymatch';

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}

mysqli_set_charset($bdd, 'utf8mb4');

$numSql = mysqli_real_escape_string($bdd, (string) $_SESSION['numero_etudiant']);

// 1. Synchronisation du rôle et du statut du profil depuis la base de données
$resMoi = mysqli_query($bdd, "
    SELECT prenom, nom, role, est_complet, photo_profil
    FROM utilisateurs
    WHERE numero_etudiant = '$numSql'
    LIMIT 1
");
$rowMoi = $resMoi ? mysqli_fetch_assoc($resMoi) : null;

if (!$rowMoi) {
    session_destroy();
    header('Location: connexion.php');
    exit;
}

$_SESSION['role']        = $rowMoi['role'];
$_SESSION['est_complet'] = (bool) $rowMoi['est_complet'];

$prenomUser = $_SESSION['prenom'] ?? $rowMoi['prenom'];
$nomUser    = $_SESSION['nom'] ?? $rowMoi['nom'];
$roleUser   = $rowMoi['role'];
$isComplet  = (bool) $rowMoi['est_complet'];
$isPremium  = ($roleUser === 'polypremium');

if ($roleUser === 'polyadmin') {
    header('Location: dashboard.php');
    exit;
}

$img_path = !empty($_SESSION['path_img'])
    ? $_SESSION['path_img']
    : (!empty($rowMoi['photo_profil']) ? '/uploads/profils/' . $rowMoi['photo_profil'] : '/images/anonymous_user.png');

// Statistiques par défaut pour "Mon activité"
$statsActivite = [
    'consultes' => 0,
    'envoyes'   => 0,
    'passes'    => 0,
];

// Requête pour récupérer un profil aléatoire à découvrir
// (Les profils déjà vus sont exclus via LEFT JOIN interactions i ... WHERE i.id IS NULL)
$sqlDecouvrir = "
        SELECT 
            u.numero_etudiant,
            u.prenom,
            u.nom,
            u.date_naissance,
            u.ville,
            u.filiere,
            u.promo,
            u.bio,
            u.photo_profil,
            e.nom AS ecole_nom
        FROM utilisateurs u
        JOIN utilisateurs moi 
            ON moi.numero_etudiant = '$numSql'
        LEFT JOIN ecoles e 
            ON u.ecole_id = e.id
        LEFT JOIN interactions i 
            ON i.utilisateur_source = moi.numero_etudiant 
            AND i.utilisateur_cible = u.numero_etudiant
        WHERE u.numero_etudiant != moi.numero_etudiant
          AND u.est_complet = 1
          AND i.id IS NULL
          AND (moi.genre_recherche IS NULL OR moi.genre_recherche = 'tous' OR u.genre = moi.genre_recherche)
          AND (u.genre_recherche IS NULL OR u.genre_recherche = 'tous' OR u.genre_recherche = moi.genre)
          AND u.role != 'polyadmin'
        ORDER BY RAND()
        LIMIT 1
";

$profil_a_afficher = true;
$nbPolycoeursAujourdhui = 5;

if ($isComplet) {
    $resCandidats = mysqli_query($bdd, $sqlDecouvrir);

    if ($resCandidats === false) {
        die("Erreur MySQL : " . mysqli_error($bdd));
    }

    $candidat = mysqli_fetch_assoc($resCandidats);

    if ($candidat === null) {
        $profil_a_afficher = false;
    } else {
        $cibleNum = mysqli_real_escape_string($bdd, $candidat['numero_etudiant']);

        // Calcul de l'âge
        $age = '';
        $ageCalcule = calculerAge($candidat['date_naissance'] ?? null);
        if ($ageCalcule !== null) {
            $age = $ageCalcule . ' ans';
        }

        // Photo principale
        $photoCandidat = !empty($candidat['photo_profil'])
            ? '/uploads/profils/' . $candidat['photo_profil']
            : '/images/anonymous_user.png';

        // Centres d'intérêt du candidat
        $resInt = mysqli_query($bdd, "
            SELECT i.intitule, i.icone 
            FROM utilisateur_interets ui 
            JOIN interets i ON i.id = ui.interet_id 
            WHERE ui.utilisateur_numero = '$cibleNum'
        ");
        $interetsCandidat = $resInt ? mysqli_fetch_all($resInt, MYSQLI_ASSOC) : [];
    }

    // Nombre de PolyCœurs envoyés aujourd'hui
    $requete_coeur = "
        SELECT COUNT(*) AS nb_polycoeurs 
        FROM interactions 
        WHERE utilisateur_source = '$numSql' 
          AND est_polyCoeur = 1 
          AND DATE(created_at) = CURDATE()
    ";

    $resCoeur = mysqli_query($bdd, $requete_coeur);
    $rowCoeur = $resCoeur ? mysqli_fetch_assoc($resCoeur) : null;

    $nbPolycoeursAujourdhui = max(0, 5 - (int) ($rowCoeur['nb_polycoeurs'] ?? 0));

    // Statistiques d'activité : profils consultés, polycœurs envoyés (1), profils passés (0)
    $requete_activite = "
        SELECT
            COUNT(*) AS consultes,
            COALESCE(SUM(est_polyCoeur = 1), 0) AS envoyes,
            COALESCE(SUM(est_polyCoeur = 0), 0) AS passes
        FROM interactions
        WHERE utilisateur_source = '$numSql'
    ";

    $resActivite = mysqli_query($bdd, $requete_activite);
    if ($resActivite && $rowActivite = mysqli_fetch_assoc($resActivite)) {
        $statsActivite = [
            'consultes' => (int) ($rowActivite['consultes'] ?? 0),
            'envoyes'   => (int) ($rowActivite['envoyes'] ?? 0),
            'passes'    => (int) ($rowActivite['passes'] ?? 0),
        ];
    }
}

// Un utilisateur premium peut toujours découvrir tant qu'il reste des profils
$peutDecouvrir = $isPremium || ($nbPolycoeursAujourdhui > 0);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Découvrir - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Styles minimes propres au feed -->
    <style>
        .feed-photo {
            height: 380px;
            object-fit: cover;
        }

        .action-btn {
            width: 58px;
            height: 58px;
            font-size: 23px;
        }

        .action-btn.like {
            width: 68px;
            height: 68px;
        }

        @media (max-width: 767.98px) {
            .feed-photo {
                height: 290px;
            }
        }
    </style>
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
                <a href="accueil.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
                    <span>🏠</span> <span>Accueil</span>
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
                <a href="profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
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
                        <strong class="d-block small"><?= htmlspecialchars(trim($prenomUser . ' ' . $nomUser) ?: 'Mon compte', ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="text-muted-custom" style="font-size: 11px;">
                            <?= $isPremium ? '💎 PolyPremium' : htmlspecialchars($roleUser, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                </div>
                <a href="action/deconnexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                    ↪ Déconnexion
                </a>
            </div>
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5 ">
            <div class="container-xl">

                <!-- BARRE SUPÉRIEURE -->
                <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                    <div>
                        <h1 class="h2 fw-bolder mb-1">
                            Quel sera ton prochain <span class="text-pink">PolyMatch ?</span>
                        </h1>
                        <p class="text-muted-custom small mb-0">
                            Découvre les étudiants qui pourraient te correspondre.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <?php if ($isPremium): ?>
                            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #fff0f6; color: #e63973; border: 1px solid #f3c6d8;">
                                💎 PolyPremium
                            </span>
                        <?php endif; ?>
                        <span class="text-muted-custom small d-none d-sm-inline">
                            Bienvenue <?= htmlspecialchars($prenomUser !== '' ? $prenomUser : 'sur PolyL♥VE', ENT_QUOTES, 'UTF-8') ?> !
                        </span>
                        <a href="profil.php">
                            <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                                alt="Mon profil" class="avatar avatar-md">
                        </a>
                    </div>
                </header>

                <?php if ($isComplet && $peutDecouvrir && $profil_a_afficher): ?>

                    <!-- GRILLE PRINCIPALE -->
                    <div class="row g-4">

                        <!-- COLONNE GAUCHE : FEED -->
                        <div class="col-lg-8">
                            <div class="card overflow-hidden mx-auto" style="max-width: 520px;" id="profileCard">
                                <div class="position-relative">
                                    <img src="<?= htmlspecialchars($photoCandidat ?? '/images/anonymous_user.png', ENT_QUOTES, 'UTF-8') ?>" alt="Photo du profil" class="w-100 feed-photo d-block" id="profilePhoto">
                                    <span class="badge rounded-pill bg-white text-pink position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm">
                                        ✨ Profil à découvrir
                                    </span>
                                </div>

                                <div class="card-body p-4">
                                    <h2 class="h4 fw-bolder mb-1" id="profileName">
                                        <?= htmlspecialchars($candidat['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= htmlspecialchars($candidat['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= !empty($age) ? '— ' . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') : '' ?>
                                    </h2>
                                    <p class="text-muted-custom small mb-3" id="profileLocation">
                                        <?= htmlspecialchars($candidat['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= !empty($candidat['ecole_nom']) ? ' • ' . htmlspecialchars($candidat['ecole_nom'], ENT_QUOTES, 'UTF-8') : '' ?>
                                    </p>
                                    <p class="text-muted-custom small lh-lg mb-3" id="profileDescription">
                                        <?= htmlspecialchars($candidat['bio'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2" id="profileTags">
                                        <?php foreach ($interetsCandidat ?? [] as $interet): ?>
                                            <span class="badge bg-light text-pink border border-pink">
                                                <?= htmlspecialchars(($interet['icone'] ?? '') . ' ' . $interet['intitule'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-4 pb-4 pt-2">
                                    <form action="action/traitementCoeur.php" method="POST" class="d-flex justify-content-center gap-4">
                                        <input type="hidden" name="cible" value="<?= htmlspecialchars($candidat['numero_etudiant'], ENT_QUOTES, 'UTF-8') ?>">

                                        <button type="submit"
                                            name="choix"
                                            value="0"
                                            class="btn btn-light border rounded-circle p-0 text-pink action-btn"
                                            id="passButton"
                                            title="Passer ce profil"
                                            aria-label="Passer ce profil">
                                            ✕
                                        </button>

                                        <button type="submit"
                                            name="choix"
                                            value="1"
                                            class="btn btn-pink rounded-circle p-0 action-btn like"
                                            id="likeButton"
                                            title="Envoyer un PolyCœur"
                                            aria-label="Envoyer un PolyCœur">
                                            ♥
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- FIN COLONNE GAUCHE -->

                        <!-- COLONNE DROITE : INFOS -->
                        <div class="col-lg-4">

                            <!-- COMPTEUR DE CŒURS -->
                            <div class="card p-4 mb-4">
                                <h3 class="h6 fw-bold mb-3">❤️ Tes PolyCœurs</h3>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <span class="fs-2 text-pink">♥</span>
                                    <div>
                                        <div class="fs-3 fw-bolder text-pink lh-1" id="heartCount">
                                            <?= $isPremium ? '∞' : $nbPolycoeursAujourdhui ?>
                                        </div>
                                        <small class="text-muted-custom">
                                            <?= $isPremium ? 'PolyCœurs illimités' : 'PolyCœurs disponibles aujourd\'hui' ?>
                                        </small>
                                    </div>
                                </div>
                                <p class="text-muted-custom small mb-0">
                                    <?= $isPremium
                                        ? 'Ton statut PolyPremium te permet d\'envoyer des PolyCœurs sans limite.'
                                        : 'Tu disposes de 5 PolyCœurs par jour pour montrer ton intérêt.' ?>
                                </p>
                            </div>

                            <!-- STATISTIQUES -->
                            <div class="card p-4 mb-4">
                                <h3 class="h6 fw-bold mb-3">✨ Mon activité</h3>
                                <div class="d-flex justify-content-between py-2 border-bottom small">
                                    <span>Profils consultés</span>
                                    <strong class="text-pink" id="viewCount"><?= $statsActivite['consultes'] ?></strong>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom small">
                                    <span>PolyCœurs envoyés</span>
                                    <strong class="text-pink" id="sentCount"><?= $statsActivite['envoyes'] ?></strong>
                                </div>
                                <div class="d-flex justify-content-between pt-2 small">
                                    <span>Profils passés</span>
                                    <strong class="text-pink" id="passCount"><?= $statsActivite['passes'] ?></strong>
                                </div>
                            </div>

                            <?php if (!$isPremium): ?>
                                <!-- PREMIUM -->
                                <div class="card premium-banner p-4 border-0">
                                    <h3 class="h6 fw-bold mb-2">💎 Passe à PolyPremium !</h3>
                                    <p class="small mb-2 opacity-90">
                                        Envie d'aller plus loin ? Découvre tous les avantages de PolyPremium :
                                    </p>
                                    <ul class="small ps-3 mb-3">
                                        <li>PolyCœurs illimités</li>
                                        <li>Découvre qui t'a liké</li>
                                        <li>Filtres supplémentaires</li>
                                    </ul>
                                    <a href="premium.php" class="btn bg-white text-pink w-100 py-2">
                                        Découvrir PolyPremium
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                        <!-- FIN COLONNE DROITE -->

                    </div>
                    <!-- FIN ROW -->

                <?php endif; ?>

                <?php if (!$isComplet): ?>
                    <div class="card profile-card border-0 rounded-4 p-4 ms-0 me-auto" style="max-width: 480px;">
                        <div class="card-body p-2">
                            <div class="display-5 mb-3">📝</div>
                            <h2 class="h4 fw-bolder text-prune mb-2">Ton profil est incomplet</h2>
                            <p class="text-muted-custom small lh-lg mb-4">
                                Remplis toutes tes informations (bio, ville, promo, genre recherché...) pour accéder à la découverte des profils.
                            </p>
                            <a href="modifier-profil.php" class="btn btn-polylove rounded-pill px-4 py-2 fw-semibold">
                                ✏️ Compléter mon profil
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!$profil_a_afficher && $isComplet && $peutDecouvrir): ?>
                    <div class="card profile-card border-0 rounded-4 p-4 ms-0 me-auto" style="max-width: 480px;">
                        <div class="card-body p-2">
                            <div class="display-5 mb-3">💗</div>
                            <h2 class="h4 fw-bolder text-prune mb-2">Aucun profil à découvrir</h2>
                            <p class="text-muted-custom small lh-lg mb-4">
                                Tu as déjà découvert tous les profils disponibles pour le moment. Reviens plus tard pour découvrir de nouveaux profils !
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($isComplet && !$peutDecouvrir && $profil_a_afficher): ?>
                    <div class="card profile-card border-0 rounded-4 p-4 ms-0 me-auto" style="max-width: 480px;">
                        <div class="card-body p-2">
                            <div class="display-5 mb-3">💔</div>
                            <h2 class="h4 fw-bolder text-prune mb-2">Plus de PolyCœurs disponibles</h2>
                            <p class="text-muted-custom small lh-lg mb-4">
                                Tu as utilisé tous tes PolyCœurs pour aujourd'hui. Reviens demain pour découvrir de nouveaux profils !
                            </p>
                        </div>
                    </div>
                    <!-- PREMIUM -->
                    <div class="card premium-banner p-4 mt-5 border-0 w-50">
                        <h3 class="h6 fw-bold mb-2">💎 Passe à PolyPremium !</h3>
                        <p class="small mb-2 opacity-90">
                            Envie d'aller plus loin ? Découvre tous les avantages de PolyPremium :
                        </p>
                        <ul class="small ps-3 mb-3">
                            <li>PolyCœurs illimités</li>
                            <li>Découvre qui t'a liké</li>
                            <li>Filtres supplémentaires</li>
                        </ul>
                        <a href="premium.php" class="btn bg-white text-pink w-100 py-2">
                            Découvrir PolyPremium
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>