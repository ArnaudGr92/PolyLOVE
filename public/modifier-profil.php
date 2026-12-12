<?php
session_start();

if (!isset($_SESSION['numero_etudiant']) || !isset($_SESSION['role']) || !isset($_SESSION['prenom']) || !isset($_SESSION['nom'])) {
    header('Location: connexion.php');
    exit;
}

$prenomUser = $_SESSION['prenom'];
$nomUser = $_SESSION['nom'];
$roleUser = $_SESSION['role'];
$img_path = $_SESSION['path_img'] ?? './../images/anonymous_user.png';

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
    $dateNaissanceUser = $user['date_naissance'] ?? '';
    $villeUser = $user['ville'] ?? '';
    $ecoleUser = $user['ecole_nom'] ?? '';
    $filiereUser = $user['filiere'] ?? '';
    $promoUser = $user['promo'] ?? '';
    $genreRechercheUser = $user['genre_recherche'] ?? '';
    $genreUser = $user['genre'] ?? '';
    $derniereModificationUser = $user['updated_at'] ?? '';
    $bioUser = $user['bio'] ?? '';
    $ecoleIdUser = $user['ecole_id'] ?? '';
} else {
    die("Utilisateur non trouvé.");
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - PolyLove</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main.css">
    <style>
        /* Petit ajustement pour rendre les badges d'intérêts cliquables */
        .btn-check:checked+.interest-pill {
            outline: 2px solid #e83e8c;
            font-weight: 600;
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
                <a href="accueil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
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
                <a href="profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2 active">
                    <span>👤</span> <span>Mon profil</span>
                </a>
                <a href="modifier-profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>⚙️</span> <span>Paramètres</span>
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top d-none d-md-block">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Photo de profil" class="avatar avatar-sm">
                    <div>
                        <strong class="d-block small"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></strong>
                        <span class="text-muted-custom" style="font-size: 11px;"><?php echo htmlspecialchars($user['role']); ?></span>
                    </div>
                </div>
                <a href="index.html" class="btn btn-pink-soft w-100 mt-3 py-2">
                    ↪ Déconnexion
                </a>
            </div>
        </aside>


        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                <div>
                    <h1 class="h2 fw-bolder mb-1">Modifier mon profil <span class="text-pink">✏️</span></h1>
                    <p class="text-muted-custom small mb-0">Mets à jour tes informations pour les autres PolyLoveurs.</p>
                </div>
                <img src="<?= htmlspecialchars($img_path, ENT_QUOTES, 'UTF-8')   ?>"
                    alt="Mon profil" class="avatar avatar-md">
            </header>

            <form action="./action/traitementProfil.php" method="POST" enctype="multipart/form-data" class="card profile-card border-0 rounded-4 p-4 p-md-5 mx-auto">

                <!-- 1. EN-TÊTE -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 pb-4 border-bottom border-pink-subtle">
                    <div class="d-flex align-items-center gap-3">
                        <img src="images/logo.png" alt="Photo de profil" height="88" class="profile-avatar rounded-circle">
                        <div>
                            <h2 class="h5 fw-bold text-prune mb-1">Photo de profil</h2>
                            <label for="photoInput" class="btn btn-pink-soft btn-sm rounded-pill px-3 fw-semibold" style="cursor: pointer;">
                                📷 Changer la photo
                            </label>
                            <input type="file" id="photoInput" name="photo" accept="image/*" class="d-none">
                            <small class="d-block text-muted-custom mt-1" style="font-size: 11px;">JPG, PNG ou WebP (max 2 Mo)</small>
                        </div>
                    </div>

                    <a href="profil.php" class="btn btn-pink-soft rounded-pill px-4 py-2 fw-semibold">
                        ← Retour au profil
                    </a>
                </div>

                <!-- 2. CORPS EN 2 COLONNES -->
                <div class="row g-4 pt-4">

                    <!-- COLONNE GAUCHE (large) : Identité + Bio + Intérêts -->
                    <div class="col-12 col-lg-7 d-flex flex-column">

                        <div class="pb-4 mb-4 border-bottom border-pink-subtle">
                            <h3 class="section-label mb-3">Identité</h3>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label for="prenom" class="form-label small text-prune opacity-75 mb-1">Prénom</label>
                                    <input type="text" id="prenom" name="prenom" class="form-control rounded-3" value="<?php echo htmlspecialchars($prenomUser, ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="nom" class="form-label small text-prune opacity-75 mb-1">Nom</label>
                                    <input type="text" id="nom" name="nom" class="form-control rounded-3" value="<?php echo htmlspecialchars($nomUser, ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="pb-4 mb-4 border-bottom border-pink-subtle">
                            <label for="bio" class="section-label mb-2 d-block">À propos de moi</label>
                            <textarea id="bio" name="bio" class="form-control rounded-3 text-prune lh-base w-100" rows="5" placeholder="Parle un peu de toi, de tes passions, de ce que tu recherches..."><?php echo htmlspecialchars($bioUser, ENT_QUOTES, "UTF-8"); ?></textarea>
                        </div>

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="section-label mb-0">Mes centres d'intérêts</h3>
                                <span id="compteurInterets" class="badge bg-rose-clair text-rose-vif rounded-pill px-3 py-1 fw-semibold">
                                    0 / 5
                                </span>
                            </div>
                            <p class="text-muted-custom small mb-3">Clique pour sélectionner ou désélectionner tes passions (5 maximum).</p>

                            <div class="d-flex flex-wrap gap-2">
                                <?php
                                $interetsUser = [];
                                $numEtu = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);
                                $resUserInt = mysqli_query($bdd, "SELECT interet_id FROM utilisateur_interets WHERE utilisateur_numero = '$numEtu'");
                                if ($resUserInt) {
                                    while ($row = mysqli_fetch_assoc($resUserInt)) {
                                        $interetsUser[] = (int) $row['interet_id'];
                                    }
                                }

                                $requete = "SELECT * FROM interets ORDER BY intitule ASC";
                                $resultat = mysqli_query($bdd, $requete);

                                if ($resultat && mysqli_num_rows($resultat) > 0) {
                                    while ($interet = mysqli_fetch_assoc($resultat)) {
                                        $id = (int) $interet['id'];
                                        $intitule = htmlspecialchars($interet['intitule'], ENT_QUOTES, 'UTF-8');
                                        $icone = htmlspecialchars($interet['icone'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $checked = in_array($id, $interetsUser) ? 'checked' : '';

                                        echo "<input type='checkbox' class='btn-check' id='interet-{$id}' name='interets[]' value='{$id}' {$checked}>";
                                        echo "<label class='interest-pill' style='cursor: pointer;' for='interet-{$id}'>{$icone} {$intitule}</label>";
                                    }
                                } else {
                                    echo '<span class="text-muted-custom">Aucun centre d\'intérêt possible.</span>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- FIN COLONNE GAUCHE -->

                    <!-- COLONNE DROITE : Informations -->
                    <div class="col-12 col-lg-5">
                        <div class="info-box rounded-4 p-3 p-md-4 h-100">
                            <h3 class="section-label mb-3">Informations</h3>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-3 small">

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="date_naissance" class="text-prune opacity-75 mb-0">🎂 Date de naissance</label>
                                    <input type="date" id="date_naissance" name="date_naissance" class="form-control form-control-sm w-auto text-prune fw-semibold" value="<?php echo htmlspecialchars($dateNaissanceUser, ENT_QUOTES, "UTF-8"); ?>">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="ville" class="text-prune opacity-75 mb-0">📍 Ville</label>
                                    <input type="text" id="ville" name="ville" class="form-control form-control-sm w-auto text-prune fw-semibold" value="<?php echo htmlspecialchars($villeUser, ENT_QUOTES, "UTF-8"); ?>">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="ecole_id" class="text-prune opacity-75 mb-0">🎓 École</label>
                                    <select id="ecole_id" name="ecole_id" class="form-select form-select-sm w-auto text-prune fw-semibold">
                                        <option value="">Choisir mon école</option>
                                        <option value="1" <?php echo ($ecoleIdUser == "1") ? "selected" : ""; ?>>Polytech Angers</option>
                                        <option value="2" <?php echo ($ecoleIdUser == "2") ? "selected" : ""; ?>>Polytech Annecy-Chambéry</option>
                                        <option value="3" <?php echo ($ecoleIdUser == "3") ? "selected" : ""; ?>>Polytech Clermont</option>
                                        <option value="4" <?php echo ($ecoleIdUser == "4") ? "selected" : ""; ?>>Polytech Dijon</option>
                                        <option value="5" <?php echo ($ecoleIdUser == "5") ? "selected" : ""; ?>>Polytech Grenoble</option>
                                        <option value="6" <?php echo ($ecoleIdUser == "6") ? "selected" : ""; ?>>Polytech Lille</option>
                                        <option value="7" <?php echo ($ecoleIdUser == "7") ? "selected" : ""; ?>>Polytech Lyon</option>
                                        <option value="8" <?php echo ($ecoleIdUser == "8") ? "selected" : ""; ?>>Polytech Marseille</option>
                                        <option value="9" <?php echo ($ecoleIdUser == "9") ? "selected" : ""; ?>>Polytech Montpellier</option>
                                        <option value="10" <?php echo ($ecoleIdUser == "10") ? "selected" : ""; ?>>Polytech Nancy</option>
                                        <option value="11" <?php echo ($ecoleIdUser == "11") ? "selected" : ""; ?>>Polytech Nantes</option>
                                        <option value="12" <?php echo ($ecoleIdUser == "12") ? "selected" : ""; ?>>Polytech Nice Sophia</option>
                                        <option value="13" <?php echo ($ecoleIdUser == "13") ? "selected" : ""; ?>>Polytech Orléans</option>
                                        <option value="14" <?php echo ($ecoleIdUser == "14") ? "selected" : ""; ?>>Polytech Paris-Saclay</option>
                                        <option value="15" <?php echo ($ecoleIdUser == "15") ? "selected" : ""; ?>>Polytech Sorbonne</option>
                                        <option value="16" <?php echo ($ecoleIdUser == "16") ? "selected" : ""; ?>>Polytech Tours</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="filiere" class="text-prune opacity-75 mb-0">📚 Spécialité</label>
                                    <input type="text" id="filiere" name="filiere" class="form-control form-control-sm w-auto text-prune fw-semibold" value="<?php echo htmlspecialchars($filiereUser, ENT_QUOTES, "UTF-8"); ?>">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="promo" class="text-prune opacity-75 mb-0">🎓 Promo</label>
                                    <select id="promo" name="promo" class="form-select form-select-sm w-auto text-prune fw-semibold">
                                        <option value="Peip" <?php echo ($promoUser === "Peip") ? "selected" : ""; ?>>Peip</option>
                                        <option value="PeiP2" <?php echo ($promoUser === "PeiP2") ? "selected" : ""; ?>>PeiP2</option>
                                        <option value="ET3" <?php echo ($promoUser === "ET3") ? "selected" : ""; ?>>ET3</option>
                                        <option value="ET4" <?php echo ($promoUser === "ET4") ? "selected" : ""; ?>>ET4</option>
                                        <option value="ET5" <?php echo ($promoUser === "ET5") ? "selected" : ""; ?>>ET5</option>
                                        <option value="APP3" <?php echo ($promoUser === "APP3") ? "selected" : ""; ?>>APP3</option>
                                        <option value="APP4" <?php echo ($promoUser === "APP4") ? "selected" : ""; ?>>APP4</option>
                                        <option value="APP5" <?php echo ($promoUser === "APP5") ? "selected" : ""; ?>>APP5</option>
                                        <option value="Alumni" <?php echo ($promoUser === "Alumni") ? "selected" : ""; ?>>Alumni</option>
                                        <option value="Non renseignée" <?php echo ($promoUser === "Non renseignée") ? "selected" : ""; ?>>Non renseignée</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="genre" class="text-prune opacity-75 mb-0">💓 Genre</label>
                                    <select id="genre" name="genre" class="form-select form-select-sm w-auto text-rose-vif fw-semibold">
                                        <option value="Homme" <?php echo ($genreUser === "Homme") ? "selected" : ""; ?>>Homme</option>
                                        <option value="Femme" <?php echo ($genreUser === "Femme") ? "selected" : ""; ?>>Femme</option>
                                        <option value="Autre" <?php echo ($genreUser === "Autre") ? "selected" : ""; ?>>Autre</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pt-1">
                                    <label for="genre_recherche" class="text-prune opacity-75 mb-0">💞 Genre recherché</label>
                                    <select id="genre_recherche" name="genre_recherche" class="form-select form-select-sm w-auto text-rose-vif fw-semibold">
                                        <option value="Femme" <?php echo ($genreRechercheUser === "Femme") ? "selected" : ""; ?>>Femme</option>
                                        <option value="Homme" <?php echo ($genreRechercheUser === "Homme") ? "selected" : ""; ?>>Homme</option>
                                        <option value="Tous" <?php echo ($genreRechercheUser === "Tous") ? "selected" : ""; ?>>Tout le monde</option>
                                    </select>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <!-- FIN COLONNE DROITE -->

                </div>
                <!-- FIN ROW -->

                <!-- 3. PIED DE CARD : Boutons d'action -->
                <div class="mt-4 pt-3 border-top border-pink-subtle d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <a href="profil.php" class="btn btn-pink-soft rounded-pill px-4 py-2 fw-semibold">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-polylove rounded-pill px-4 py-2 fw-semibold">
                        💾 Enregistrer les modifications
                    </button>
                </div>

            </form>
        </main>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const MAX_INTERETS = 5;
            const checkboxes = document.querySelectorAll('input[name="interets[]"]');
            const compteur = document.getElementById('compteurInterets');

            function majLimiteInterets() {
                const nbCoches = document.querySelectorAll('input[name="interets[]"]:checked').length;


                compteur.textContent = `${nbCoches} / ${MAX_INTERETS}`;


                checkboxes.forEach(cb => {
                    if (!cb.checked) {
                        cb.disabled = (nbCoches >= MAX_INTERETS);
                    }
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', majLimiteInterets);
            });

            // Appliquer immédiatement au chargement de la page
            majLimiteInterets();
        });
    </script>


</body>

</html>