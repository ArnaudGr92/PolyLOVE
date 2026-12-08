<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyLove</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/main.css" rel="stylesheet">
</head>

<body class="bg-rose-clair">
    <div class="container my-5">
        <div class="card col-12 col-md-6 mx-auto text-prune p-4 rounded-4 shadow-sm bg-rose-moyen">
            <h1 class="mb-3">Inscription - PolyL♥VE</h1>

            <?php
            // 1. Récupération des infos du formulaire
            $nom             = trim($_POST['nom'] ?? "");
            $prenom          = trim($_POST['prenom'] ?? "");
            $numero_etudiant = trim($_POST['numero_etudiant'] ?? "");
            $date_naissance  = trim($_POST['date_naissance'] ?? "");
            $genre           = trim($_POST['genre'] ?? "");
            $ecole_id        = (int) ($_POST['ecole_id'] ?? 0);
            $password        = $_POST['password'] ?? "";

            // 2. Vérification des champs obligatoires
            if (
                $nom === "" ||
                $prenom === "" ||
                $numero_etudiant === "" ||
                $date_naissance === "" ||
                !in_array($genre, ['homme', 'femme'], true) ||
                $ecole_id < 1 ||
                $ecole_id > 16 ||
                $password === ""
            ) {
                echo "<p class='text-fond'>Champs manquants ou invalides, veuillez refaire votre inscription <a class='text-fond fw-bold' href='inscription.html'>ici</a>.</p>";
            } else {
                // 3. Connexion et requêtes SQL
                $host = 'db';
                $user = "app_user";
                $pass = "app_password";
                $base = "mon_projet";

                try {
                    $bdd = mysqli_connect($host, $user, $pass, $base);
                    mysqli_set_charset($bdd, "utf8mb4");

                    // Échappement des chaînes
                    $nomSql           = mysqli_real_escape_string($bdd, $nom);
                    $prenomSql        = mysqli_real_escape_string($bdd, $prenom);
                    $numEtudiantSql   = mysqli_real_escape_string($bdd, $numero_etudiant);
                    $dateNaissanceSql = mysqli_real_escape_string($bdd, $date_naissance);
                    $genreSql         = mysqli_real_escape_string($bdd, $genre);
                    $passwordHash     = password_hash($password, PASSWORD_DEFAULT);
                    $passwordHashSql  = mysqli_real_escape_string($bdd, $passwordHash);

                    // Vérification si l'utilisateur existe déjà
                    $query  = "SELECT numero_etudiant FROM utilisateurs WHERE numero_etudiant = '$numEtudiantSql'";
                    $result = mysqli_query($bdd, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        echo "<p class='text-fond'>Un compte avec ce numéro d'étudiant existe déjà. Veuillez vous connecter <a class='text-fond fw-bold' href='connexion.php'>ici</a>.</p>";
                    } else {
                        $insertQuery = "INSERT INTO utilisateurs (
                                            numero_etudiant, password, prenom, nom, date_naissance, genre, ecole_id, role
                                        ) VALUES (
                                            '$numEtudiantSql', '$passwordHashSql', '$prenomSql', '$nomSql', '$dateNaissanceSql', '$genreSql', $ecole_id, 'polyloveur'
                                        )";

                        mysqli_query($bdd, $insertQuery);
                        echo "<p class='text-fond'>Votre compte a bien été créé. Vous pouvez maintenant vous connecter <a class='text-fond fw-bold' href='connexion.php'>ici</a>.</p>";
                    }

                    if ($result) {
                        mysqli_free_result($result);
                    }
                    mysqli_close($bdd);

                } catch (mysqli_sql_exception $e) {
                    echo "<p class='text-fond'>Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
                }
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>