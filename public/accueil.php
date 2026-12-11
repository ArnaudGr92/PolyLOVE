<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: connexion.php');
    exit;
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'polyadmin') {
    header('Location: dashboard.php');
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

//SESSION 

$prenomUser = $_SESSION['prenom'];
$nomUser = $_SESSION['nom'];
$roleUser = $_SESSION['role'] ?? '';
$img_path = $_SESSION['path_img'] ?? '/images/anonymous_user.png';


//BDD connexion
$host = 'db';
$user = 'app_user';
$pass = 'app_password';
$base = 'polymatch';

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}

mysqli_set_charset($bdd, 'utf8');

//On récupère les profils des autres utilisateurs non déjà vu
$numSql = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);


//Requete pour récupérer un profil aléatoire à découvrir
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
          AND (moi.genre_recherche = 'tous' OR u.genre = moi.genre_recherche)
          AND (u.genre_recherche = 'tous' OR u.genre_recherche = moi.genre)
          AND u.role != 'polyadmin'
        ORDER BY RAND()
        LIMIT 1
";

//echo $sqlDecouvrir;
$resCandidats = mysqli_query($bdd, $sqlDecouvrir);

if ($resCandidats === false) {
    die("Erreur MySQL : " . mysqli_error($bdd));
}

$candidat = mysqli_fetch_assoc($resCandidats);

if ($candidat === null) {
    echo "Aucun profil à découvrir pour le moment. Reviens plus tard !";
    exit;
} else {

    $cibleNum = mysqli_real_escape_string($bdd, $candidat['numero_etudiant']);

    // Calcul de l'âge
    $age = '';
    if (!empty($candidat['date_naissance'])) {
        $age = (new DateTime($candidat['date_naissance']))->diff(new DateTime())->y . ' ans';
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
                <a href="#decouvrir" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>🔎</span> <span>Découvrir</span>
                </a>
                <a href="polycoeurs.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>❤️</span> <span>Mes PolyCœurs</span>
                </a>
                <a href="matchs.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💞</span> <span>Mes matchs</span>
                </a>
                <a href="messages.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>💬</span> <span>Messages</span>
                </a>
                <?php if ($roleUser === 'polyadmin'): ?>
                    <a href="dashboard.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                        <span>🛡️</span> <span>Espace Admin</span>
                    </a>
                <?php endif; ?>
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
                    <img src="<?= $img_path ?>"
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
            <div class="container-xl">

                <!-- BARRE SUPÉRIEURE -->
                <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                    <div>
                        <h2 class="h3 fw-bolder mb-1">Découvrir</h2>
                        <p class="text-muted-custom small mb-0">
                            Fais de nouvelles rencontres au sein de Polytech ❤️
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted-custom small d-none d-sm-inline">
                            Bienvenue <?= $prenomUser !== '' ? $prenomUser : 'sur PolyL♥VE' ?> !
                        </span>
                        <a href="profil.html">
                            <img src="<?= $img_path ?>"
                                alt="Mon profil" class="avatar avatar-md">
                        </a>
                    </div>
                </header>

                <!-- TITRE DU FEED -->
                <section class="mb-4" id="decouvrir">
                    <h1 class="h2 fw-bolder mb-1">
                        Quel sera ton prochain <span class="text-pink">match ?</span>
                    </h1>
                    <p class="text-muted-custom small mb-0">
                        Découvre les étudiants qui pourraient te correspondre.
                    </p>
                </section>

                <!-- GRILLE PRINCIPALE -->
                <div class="row g-4">

                    <!-- COLONNE PROFIL -->
                    <div class="col-lg-8">
                        <div class="card overflow-hidden mx-auto" style="max-width: 520px;" id="profileCard">
                            <div class="position-relative">
                                <img src="" alt="Photo du profil" class="w-100 feed-photo d-block" id="profilePhoto">
                                <span class="badge rounded-pill bg-white text-pink position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm">
                                    ✨ Profil à découvrir
                                </span>
                            </div>

                            <div class="card-body p-4">
                                <h2 class="h4 fw-bolder mb-1" id="profileName"></h2>
                                <p class="text-muted-custom small mb-3" id="profileLocation"></p>
                                <p class="text-muted-custom small lh-lg mb-3" id="profileDescription"></p>
                                <div class="d-flex flex-wrap gap-2" id="profileTags"></div>
                            </div>

                            <div class="d-flex align-items-center justify-content-center gap-4 pb-4 pt-2">
                                <button type="button"
                                    class="btn btn-light border rounded-circle p-0 text-pink action-btn"
                                    id="passButton"
                                    title="Passer ce profil"
                                    aria-label="Passer ce profil">
                                    ✕
                                </button>

                                <button type="button"
                                    class="btn btn-pink rounded-circle p-0 action-btn like"
                                    id="likeButton"
                                    title="Envoyer un PolyCœur"
                                    aria-label="Envoyer un PolyCœur">
                                    ♥
                                </button>
                            </div>
                        </div>

                        <!-- PLUS DE PROFILS -->
                        <div class="text-center py-5 px-3 text-muted-custom d-none" id="emptyMessage">
                            <div class="display-4 mb-3">💗</div>
                            <h3 class="h4 fw-bold text-dark">Tu as fait le tour !</h3>
                            <p class="small mb-3">Il n'y a plus de profils à découvrir pour le moment.</p>
                            <button type="button" class="btn btn-pink px-4 py-2" id="restartButton">
                                Recommencer
                            </button>
                        </div>
                    </div>

                    <!-- COLONNE LATÉRALE DROITE -->
                    <div class="col-lg-4">

                        <!-- COMPTEUR DE CŒURS -->
                        <div class="card p-4 mb-4">
                            <h3 class="h6 fw-bold mb-3">❤️ Tes PolyCœurs</h3>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="fs-2 text-pink">♥</span>
                                <div>
                                    <div class="fs-3 fw-bolder text-pink lh-1" id="heartCount">5</div>
                                    <small class="text-muted-custom">PolyCœurs disponibles aujourd'hui</small>
                                </div>
                            </div>
                            <p class="text-muted-custom small mb-0">
                                Tu disposes de 5 PolyCœurs par jour pour montrer ton intérêt.
                            </p>
                        </div>

                        <!-- STATISTIQUES -->
                        <div class="card p-4 mb-4">
                            <h3 class="h6 fw-bold mb-3">✨ Mon activité</h3>
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span>Profils consultés</span>
                                <strong class="text-pink" id="viewCount">0</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span>PolyCœurs envoyés</span>
                                <strong class="text-pink" id="sentCount">0</strong>
                            </div>
                            <div class="d-flex justify-content-between pt-2 small">
                                <span>Profils passés</span>
                                <strong class="text-pink" id="passCount">0</strong>
                            </div>
                        </div>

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
                            <a href="premium.html" class="btn bg-white text-pink w-100 py-2">
                                Découvrir PolyPremium
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </main>

    </div>

    <!-- TOAST BOOTSTRAP -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast align-items-center text-white border-0 rounded-4"
            style="background-color: var(--text);" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body small" id="toastMessage"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const profiles = <?= json_encode($profiles, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;

        let currentProfile = 0;
        let heartsRemaining = 5;
        let views = 0;
        let likesSent = 0;
        let profilesPassed = 0;

        const profileName = document.getElementById("profileName");
        const profileLocation = document.getElementById("profileLocation");
        const profileDescription = document.getElementById("profileDescription");
        const profilePhoto = document.getElementById("profilePhoto");
        const profileTags = document.getElementById("profileTags");

        const heartCount = document.getElementById("heartCount");
        const viewCount = document.getElementById("viewCount");
        const sentCount = document.getElementById("sentCount");
        const passCount = document.getElementById("passCount");

        const profileCard = document.getElementById("profileCard");
        const emptyMessage = document.getElementById("emptyMessage");
        const passButton = document.getElementById("passButton");
        const likeButton = document.getElementById("likeButton");

        const toastEl = document.getElementById("liveToast");
        const toastMessage = document.getElementById("toastMessage");
        const bsToast = new bootstrap.Toast(toastEl, {
            delay: 2500
        });

        function showToast(message) {
            toastMessage.textContent = message;
            bsToast.show();
        }

        function updateCounters() {
            heartCount.textContent = heartsRemaining;
            viewCount.textContent = views;
            sentCount.textContent = likesSent;
            passCount.textContent = profilesPassed;
            likeButton.disabled = heartsRemaining <= 0;
        }

        function displayProfile() {
            if (currentProfile >= profiles.length) {
                profileCard.classList.add("d-none");
                emptyMessage.classList.remove("d-none");
                return;
            }

            const profile = profiles[currentProfile];
            profileName.textContent = profile.name;
            profileLocation.textContent = profile.location;
            profileDescription.textContent = profile.description;
            profilePhoto.src = profile.photo;

            profileTags.innerHTML = "";
            (profile.tags || []).forEach(tag => {
                const span = document.createElement("span");
                span.className = "badge rounded-pill px-3 py-2 fw-semibold";
                span.style.backgroundColor = "var(--bg-tint)";
                span.style.color = "var(--pink-dark)";
                span.textContent = tag;
                profileTags.appendChild(span);
            });

            views++;
            updateCounters();
        }

        function nextProfile() {
            currentProfile++;
            displayProfile();
        }

        passButton.addEventListener("click", () => {
            if (currentProfile >= profiles.length) return;
            profilesPassed++;
            updateCounters();
            showToast("Profil passé 👋");
            nextProfile();
        });

        likeButton.addEventListener("click", () => {
            if (heartsRemaining <= 0) {
                showToast("Tu n'as plus de PolyCœurs disponibles !");
                return;
            }
            if (currentProfile >= profiles.length) return;
            heartsRemaining--;
            likesSent++;
            updateCounters();
            showToast("PolyCœur envoyé avec succès ! ❤️");
            nextProfile();
        });

        document.getElementById("restartButton").addEventListener("click", () => {
            currentProfile = 0;
            emptyMessage.classList.add("d-none");
            profileCard.classList.remove("d-none");
            displayProfile();
        });

        displayProfile();
    </script>
</body>

</html>