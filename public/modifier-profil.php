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
        .btn-check:checked + .interest-pill {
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
                <a href="accueil.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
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
            </nav>

            <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
                Mon espace
            </p>

            <nav class="nav flex-row flex-md-column gap-1 overflow-x-auto flex-nowrap">
                <a href="profil.html" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>👤</span> <span>Mon profil</span>
                </a>
                <a href="modifier-profil.html" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
                    <span>⚙️</span> <span>Paramètres</span>
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top d-none d-md-block">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100"
                        alt="Photo de profil" class="avatar avatar-sm">
                    <div>
                        <strong class="d-block small">Camille Laurent</strong>
                        <span class="text-muted-custom" style="font-size: 11px;">Étudiant</span>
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
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100"
                    alt="Mon profil" class="avatar avatar-md">
            </header>

            <form action="./action/traitementProfil.php" method="POST" enctype="multipart/form-data" class="card profile-card border-0 rounded-4 p-4 p-md-5 mx-auto">

                <!-- 1. EN-TÊTE : Photo ronde + changement photo | Bouton retour à droite -->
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

                    <a href="profil.html" class="btn btn-pink-soft rounded-pill px-4 py-2 fw-semibold">
                        ← Retour au profil
                    </a>
                </div>

                <!-- 2. CORPS EN 2 COLONNES ÉQUILIBRÉES -->
                <div class="row g-4 pt-4">

                    <!-- Colonne gauche : Identité + À propos de moi + Centres d'intérêts -->
                    <div class="col-12 col-md-6 d-flex flex-column">
                        
                        <!-- Prénom & Nom -->
                        <div class="pb-4 mb-4 border-bottom border-pink-subtle">
                            <h3 class="section-label mb-3">Identité</h3>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label for="prenom" class="form-label small text-prune opacity-75 mb-1">Prénom</label>
                                    <input type="text" id="prenom" name="prenom" class="form-control rounded-3" value="Camille" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="nom" class="form-label small text-prune opacity-75 mb-1">Nom</label>
                                    <input type="text" id="nom" name="nom" class="form-control rounded-3" value="Laurent" required>
                                </div>
                            </div>
                        </div>

                        <!-- Bio -->
                        <div class="pb-4 mb-4 border-bottom border-pink-subtle">
                            <label for="bio" class="section-label mb-2 d-block">À propos de moi</label>
                            <textarea id="bio" name="bio" class="form-control rounded-3 text-prune lh-base" rows="4" placeholder="Parle un peu de toi, de tes passions, de ce que tu recherches...">Étudiant en cycle ingénieur à Polytech Paris-Saclay. Toujours partant pour un foot, un bon ciné ou découvrir de nouveaux endroits !</textarea>
                        </div>

                        <!-- Centres d'intérêts -->
                        <div>
                            <h3 class="section-label mb-2">Mes centres d'intérêts</h3>
                            <p class="text-muted-custom small mb-3">Clique pour sélectionner ou désélectionner tes passions.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <input type="checkbox" class="btn-check" id="int-foot" name="interets[]" value="football" checked>
                                <label class="interest-pill" style="cursor: pointer;" for="int-foot">⚽ Football</label>

                                <input type="checkbox" class="btn-check" id="int-voyages" name="interets[]" value="voyages" checked>
                                <label class="interest-pill" style="cursor: pointer;" for="int-voyages">✈️ Voyages</label>

                                <input type="checkbox" class="btn-check" id="int-musique" name="interets[]" value="musique" checked>
                                <label class="interest-pill" style="cursor: pointer;" for="int-musique">🎵 Musique</label>

                                <input type="checkbox" class="btn-check" id="int-tech" name="interets[]" value="tech" checked>
                                <label class="interest-pill" style="cursor: pointer;" for="int-tech">💻 Tech</label>

                                <input type="checkbox" class="btn-check" id="int-cinema" name="interets[]" value="cinema" checked>
                                <label class="interest-pill" style="cursor: pointer;" for="int-cinema">🍿 Cinéma</label>

                                <input type="checkbox" class="btn-check" id="int-sport" name="interets[]" value="sport">
                                <label class="interest-pill" style="cursor: pointer;" for="int-sport">🏋️ Sport</label>

                                <input type="checkbox" class="btn-check" id="int-cuisine" name="interets[]" value="cuisine">
                                <label class="interest-pill" style="cursor: pointer;" for="int-cuisine">🍳 Cuisine</label>

                                <input type="checkbox" class="btn-check" id="int-jeux" name="interets[]" value="jeux">
                                <label class="interest-pill" style="cursor: pointer;" for="int-jeux">🎮 Jeux vidéo</label>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne droite : Encadré Informations -->
                    <div class="col-12 col-md-6">
                        <div class="info-box rounded-4 p-3 p-md-4 h-100">
                            <h3 class="section-label mb-3">Informations</h3>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-3 small">
                                
                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="date_naissance" class="text-prune opacity-75 mb-0">🎂 Date de naissance</label>
                                    <input type="date" id="date_naissance" name="date_naissance" class="form-control form-control-sm w-auto text-prune fw-semibold" value="2005-06-15">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="ville" class="text-prune opacity-75 mb-0">📍 Ville</label>
                                    <input type="text" id="ville" name="ville" class="form-control form-control-sm w-auto text-prune fw-semibold" value="Antony">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="ecole_id" class="text-prune opacity-75 mb-0">🎓 École</label>
                                    <select id="ecole_id" name="ecole_id" class="form-select form-select-sm w-auto text-prune fw-semibold">
                                        <option value="1" selected>Polytech Paris-Saclay</option>
                                        <option value="2">Polytech Sorbonne</option>
                                        <option value="3">Polytech Lyon</option>
                                        <option value="4">Polytech Lille</option>
                                        <option value="5">Polytech Nantes</option>
                                        <option value="6">Polytech Marseille</option>
                                        <option value="7">Polytech Nice Sophia</option>
                                        <option value="8">Polytech Montpellier</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="filiere" class="text-prune opacity-75 mb-0">📚 Spécialité</label>
                                    <input type="text" id="filiere" name="filiere" class="form-control form-control-sm w-auto text-prune fw-semibold" value="Informatique (INFO)">
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="promo" class="text-prune opacity-75 mb-0">🎓 Promo</label>
                                    <select id="promo" name="promo" class="form-select form-select-sm w-auto text-prune fw-semibold">
                                        <option value="2026">2026</option>
                                        <option value="2027">2027</option>
                                        <option value="2028">2028</option>
                                        <option value="2029" selected>2029</option>
                                        <option value="2030">2030</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-2 border-bottom border-pink-subtle">
                                    <label for="genre" class="text-prune opacity-75 mb-0">💓 Genre</label>
                                    <select id="genre" name="genre" class="form-select form-select-sm w-auto text-rose-vif fw-semibold">
                                        <option value="Homme" selected>Homme</option>
                                        <option value="Femme">Femme</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                </li>

                                <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pt-1">
                                    <label for="genre_recherche" class="text-prune opacity-75 mb-0">💞 Genre recherché</label>
                                    <select id="genre_recherche" name="genre_recherche" class="form-select form-select-sm w-auto text-rose-vif fw-semibold">
                                        <option value="Femme" selected>Femme</option>
                                        <option value="Homme">Homme</option>
                                        <option value="Tous">Tout le monde</option>
                                    </select>
                                </li>

                            </ul>
                        </div>
                    </div>

                </div>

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
</body>

</html>