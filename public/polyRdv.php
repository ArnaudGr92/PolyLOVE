<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: connexion.php');
    exit;
}

$role       = $_SESSION['role'] ?? 'polyloveur';
$prenomUser = htmlspecialchars($_SESSION['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$nomUser    = htmlspecialchars($_SESSION['nom'] ?? '', ENT_QUOTES, 'UTF-8');
$img_path   = htmlspecialchars(!empty($_SESSION['path_img']) ? $_SESSION['path_img'] : 'images/anonymous_user.png', ENT_QUOTES, 'UTF-8');

// Connexion BDD
$bdd = mysqli_connect('db', 'app_user', 'app_password', 'polymatch');
if (!$bdd) {
    die('Échec de connexion au serveur de base de données : ' . mysqli_connect_error());
}
mysqli_set_charset($bdd, 'utf8mb4');

$numSql = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);

// Récupérer uniquement les RDV non passés (aujourd'hui ou futur)
$requete = "
    SELECT 
        r.id,
        r.utilisateur_proposeur,
        r.utilisateur_invite,
        r.date_rdv,
        r.lieu,
        r.message,
        r.statut,
        u.numero_etudiant AS autre_numero,
        u.prenom AS autre_prenom,
        u.nom AS autre_nom,
        u.date_naissance AS autre_naissance,
        u.photo_profil AS autre_photo,
        u.promo AS autre_promo,
        u.ville AS autre_ville,
        e.nom AS autre_ecole
    FROM rendez_vous r
    JOIN utilisateurs u 
        ON u.numero_etudiant = CASE 
            WHEN r.utilisateur_proposeur = '$numSql' THEN r.utilisateur_invite 
            ELSE r.utilisateur_proposeur 
        END
    LEFT JOIN ecoles e ON u.ecole_id = e.id
    WHERE (r.utilisateur_proposeur = '$numSql' OR r.utilisateur_invite = '$numSql')
      AND DATE(r.date_rdv) >= CURDATE()
    ORDER BY r.date_rdv ASC
";

$res = mysqli_query($bdd, $requete);
if (!$res) {
    die('Erreur SQL : ' . mysqli_error($bdd));
}

// Classement dans les différentes catégories
$categoriesRdv = [
    'recus'    => [], // Invitations reçues en attente de ma réponse
    'acceptes' => [], // RDV confirmés
    'envoyes'  => [], // Invitations que j'ai envoyées (en attente)
    'refuses'  => [], // RDV refusés ou annulés
];

while ($row = mysqli_fetch_assoc($res)) {
    if ($row['statut'] === 'en_attente') {
        if ($row['utilisateur_invite'] === $_SESSION['numero_etudiant']) {
            $categoriesRdv['recus'][] = $row;
        } else {
            $categoriesRdv['envoyes'][] = $row;
        }
    } elseif ($row['statut'] === 'accepte') {
        $categoriesRdv['acceptes'][] = $row;
    } else {
        $categoriesRdv['refuses'][] = $row;
    }
}

// Configuration des cases de sélection
$metaCategories = [
    'recus' => [
        'titre' => 'Invitations reçues',
        'icone' => '📩',
        'vide'  => 'Aucune invitation de rendez-vous en attente de réponse.',
    ],
    'acceptes' => [
        'titre' => 'RDV confirmés',
        'icone' => '💞',
        'vide'  => 'Tu n\'as aucun rendez-vous confirmé à venir.',
    ],
    'envoyes' => [
        'titre' => 'Invitations envoyées',
        'icone' => '⏳',
        'vide'  => 'Aucune demande envoyée en attente de réponse.',
    ],
    'refuses' => [
        'titre' => 'Refusés / Annulés',
        'icone' => '❌',
        'vide'  => 'Aucun rendez-vous refusé ou annulé à venir.',
    ],
];

$catActive = $_GET['cat'] ?? 'recus';
if (!array_key_exists($catActive, $metaCategories)) {
    $catActive = 'recus';
}

$rdvsAffiches = $categoriesRdv[$catActive];
$totalAvenir  = count($categoriesRdv['recus']) + count($categoriesRdv['acceptes']) + count($categoriesRdv['envoyes']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes PolyRDV — PolyLOVE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
                <a href="accueil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>🏠</span> <span>Accueil</span>
                </a>
                <a href="polycoeurs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>❤️</span> <span>Mes PolyCœurs</span>
                </a>
                <a href="matchs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💞</span> <span>Mes PolyMatchs</span>
                </a>
                <a href="polyRdv.php" class="active nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💬</span> <span>Mes PolyRDV</span>
                </a>
            </nav>

            <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
                Mon espace
            </p>

            <nav class="nav flex-column gap-1 d-none d-md-flex">
                <a href="profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>👤</span> <span>Mon profil</span>
                </a>
                <a href="modifier-profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>⚙️</span> <span>Paramètres</span>
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top d-none d-md-block">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= $img_path ?>"
                        alt="Photo de profil" class="avatar avatar-sm object-fit-cover">
                    <div>
                        <strong class="d-block small"><?= $prenomUser . ($nomUser ? ' ' . $nomUser : '') ?></strong>
                        <span class="text-muted-custom" style="font-size: 11px;"><?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
                <a href="connexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                    ↪ Déconnexion
                </a>
            </div>
        </aside>

        <!-- CONTENU PRINCIPAL : MES POLYRDV -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <div class="container-xl">

                <div class="card p-4 p-md-5">
                    <!-- En-tête -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
                        <div>
                            <h1 class="h3 fw-bolder mb-1">
                                Mes PolyRDV <span class="text-pink">📅</span>
                            </h1>
                            <p class="text-muted-custom small mb-0">
                                Gère tes invitations et tes prochaines rencontres à venir.
                            </p>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                            style="background-color: var(--bg-tint); color: var(--pink-dark);">
                            <?= $totalAvenir ?> RDV à venir
                        </span>
                    </div>

                    <!-- Messages de confirmation -->
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success rounded-4 small py-2 px-3 mb-4">
                            <?php if ($_GET['success'] === 'accepte'): ?>
                                💞 Rendez-vous confirmé ! Retrouve-le dans l'onglet <strong>RDV confirmés</strong>.
                            <?php elseif ($_GET['success'] === 'refuse'): ?>
                                Invitation refusée.
                            <?php elseif ($_GET['success'] === 'annule'): ?>
                                Demande de rendez-vous annulée.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- CASES DE SÉLECTION DES CATÉGORIES -->
                    <div class="row g-2 g-md-3 mb-4">
                        <?php foreach ($metaCategories as $cle => $infos): ?>
                            <?php
                            $estSelectionnee = ($catActive === $cle);
                            $nbDansCat = count($categoriesRdv[$cle]);
                            ?>
                            <div class="col-6 col-lg-3">
                                <a href="polyRdv.php?cat=<?= $cle ?>"
                                    class="text-decoration-none d-block h-100 p-3 rounded-4 border text-center transition <?= $estSelectionnee ? 'shadow-sm border-2' : 'bg-white' ?>"
                                    style="<?= $estSelectionnee
                                                ? 'background-color: var(--bg-tint); border-color: var(--pink-dark) !important; color: var(--pink-dark);'
                                                : 'color: inherit;' ?>">
                                    <div class="fs-4 mb-1"><?= $infos['icone'] ?></div>
                                    <div class="fw-bold small mb-1"><?= $infos['titre'] ?></div>
                                    <span class="badge rounded-pill <?= $estSelectionnee ? 'bg-white text-pink' : 'bg-light text-muted-custom' ?>">
                                        <?= $nbDansCat ?>
                                    </span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- LISTE DES RDV DE LA CASE SÉLECTIONNÉE -->
                    <?php if (!empty($rdvsAffiches)): ?>
                        <div class="row g-4">
                            <?php foreach ($rdvsAffiches as $rdv): ?>
                                <?php
                                $prenomAutre = htmlspecialchars($rdv['autre_prenom'] ?? '', ENT_QUOTES, 'UTF-8');
                                $nomAutre    = htmlspecialchars($rdv['autre_nom'] ?? '', ENT_QUOTES, 'UTF-8');

                                $ageAutre = null;
                                if (!empty($rdv['autre_naissance'])) {
                                    $ageAutre = (new DateTime($rdv['autre_naissance']))->diff(new DateTime())->y;
                                }
                                $titreCard = $prenomAutre . ($nomAutre ? ' ' . $nomAutre : '') . ($ageAutre !== null ? ', ' . $ageAutre . ' ans' : '');

                                $ecoleAutre = htmlspecialchars($rdv['autre_ecole'] ?? 'École non renseignée', ENT_QUOTES, 'UTF-8');
                                $detailsParts = array_filter([
                                    ($rdv['autre_promo'] && $rdv['autre_promo'] !== 'Non renseignée') ? $rdv['autre_promo'] : null,
                                    $rdv['autre_ville'] ?: null,
                                ]);
                                $sousTitre = $ecoleAutre . (!empty($detailsParts) ? ' • ' . htmlspecialchars(implode(' • ', $detailsParts), ENT_QUOTES, 'UTF-8') : '');

                                // Photo de l'autre utilisateur
                                $photoAutre = 'images/anonymous_user.png';
                                if (!empty($rdv['autre_photo'])) {
                                    $photoAutre = (strpos($rdv['autre_photo'], 'uploads/') === 0 || strpos($rdv['autre_photo'], '/') === 0)
                                        ? $rdv['autre_photo']
                                        : 'uploads/profils/' . $rdv['autre_photo'];
                                }
                                $photoAutre = htmlspecialchars($photoAutre, ENT_QUOTES, 'UTF-8');

                                // Formatage de la date (ajoute l'heure uniquement si différente de 00:00)
                                $timestampRdv = strtotime($rdv['date_rdv']);
                                $dateTexte = date('d/m/Y', $timestampRdv);
                                if (date('H:i', $timestampRdv) !== '00:00') {
                                    $dateTexte .= ' à ' . date('H:i', $timestampRdv);
                                }

                                $lieuTexte = trim((string) ($rdv['lieu'] ?? ''));
                                $msgTexte  = trim((string) ($rdv['message'] ?? ''));
                                ?>

                                <div class="col-md-6 col-xl-4">
                                    <article class="card text-center h-100 p-4 border" style="background-color: #FFFBFD;">
                                        <img class="avatar mx-auto mb-3 border border-4 border-white shadow-sm object-fit-cover"
                                            style="width: 100px; height: 100px;"
                                            src="<?= $photoAutre ?>"
                                            alt="<?= $prenomAutre ?>">

                                        <h3 class="h5 fw-bold mb-1"><?= $titreCard ?></h3>
                                        <p class="small text-muted-custom mb-3"><?= $sousTitre ?></p>

                                        <!-- Badge Date & Lieu -->
                                        <div class="mb-3">
                                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                                style="background-color: var(--bg-tint); color: var(--pink-dark);">
                                                📅 Le <?= $dateTexte ?>
                                            </span>
                                            <?php if ($lieuTexte !== '' && $lieuTexte !== 'À définir'): ?>
                                                <div class="small text-muted-custom mt-2">
                                                    📍 <?= htmlspecialchars($lieuTexte, ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($msgTexte !== ''): ?>
                                            <p class="small fst-italic text-muted-custom bg-white rounded-3 p-2 border mb-3">
                                                « <?= htmlspecialchars($msgTexte, ENT_QUOTES, 'UTF-8') ?> »
                                            </p>
                                        <?php endif; ?>

                                        <!-- Actions selon la catégorie active -->
                                        <div class="mt-auto pt-3 border-top">
                                            <?php if ($catActive === 'recus'): ?>
                                                <form action="action/repondreRdv.php" method="post" class="d-flex gap-2">
                                                    <input type="hidden" name="rdv_id" value="<?= (int) $rdv['id'] ?>">
                                                    <button type="submit" name="decision" value="accepte"
                                                        class="btn btn-pink btn-sm flex-fill rounded-pill py-2 fw-semibold">
                                                        ✅ Accepter
                                                    </button>
                                                    <button type="submit" name="decision" value="refuse"
                                                        class="btn btn-light border btn-sm flex-fill rounded-pill py-2 text-pink fw-semibold">
                                                        ✕ Refuser
                                                    </button>
                                                </form>

                                            <?php elseif ($catActive === 'acceptes'): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-semibold w-100">
                                                    💞 Rendez-vous confirmé
                                                </span>

                                            <?php elseif ($catActive === 'envoyes'): ?>
                                                <div class="d-flex flex-column gap-2">
                                                    <input type="hidden" name="rdv_id" value="<?= (int) $rdv['id'] ?>">
                                                    <span class="small text-muted-custom">⏳ En attente de sa réponse</span>
                                            </div>

                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2 w-100">
                                                    <?= $rdv['statut'] === 'annule' ? 'Annulé' : 'Refusé' ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 rounded-4" style="background-color: #FFFBFD;">
                            <div class="fs-1 mb-2"><?= $metaCategories[$catActive]['icone'] ?></div>
                            <p class="text-muted-custom mb-0">
                                <?= $metaCategories[$catActive]['vide'] ?>
                            </p>
                        </div>
                    <?php endif; ?>

                </div>

            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>