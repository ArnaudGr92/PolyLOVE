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
            $nom          = trim($_POST['nom'] ?? "");
            $prenom       = trim($_POST['prenom'] ?? "");
            $num_etudiant = trim($_POST['num_etudiant'] ?? "");
            $ecole        = trim($_POST['ecole'] ?? "");
            $password     = trim($_POST['password'] ?? "");

            // 2. Vérification des champs obligatoires
            if ($nom === "" || $prenom === "" || $num_etudiant === "" || $ecole === "" || $password === "") {
                echo "<p class='text-fond'>Champs manquants, veuillez refaire votre inscription <a class='text-fond fw-bold' href='inscription.html'>ici</a>.</p>";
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
                    $nomSql          = mysqli_real_escape_string($bdd, $nom);
                    $prenomSql       = mysqli_real_escape_string($bdd, $prenom);
                    $numEtudiantSql  = mysqli_real_escape_string($bdd, $num_etudiant);
                    $ecoleSql        = mysqli_real_escape_string($bdd, $ecole);
                    $passwordHash    = password_hash($password, PASSWORD_DEFAULT);

                    // Vérification si l'utilisateur existe déjà
                    $query  = "SELECT numero_etudiant FROM User WHERE numero_etudiant = '$numEtudiantSql'";
                    $result = mysqli_query($bdd, $query);

                    if (mysqli_num_rows($result) > 0) {
                        echo "<p class='text-fond'>Un compte avec ce numéro d'étudiant existe déjà. Veuillez vous connecter <a class='text-fond fw-bold' href='formulaire.html'>ici</a>.</p>";
                    } else {
                        $insertQuery = "INSERT INTO User (nom, prenom, numero_etudiant, ecole, password, role) 
                                        VALUES ('$nomSql', '$prenomSql', '$numEtudiantSql', '$ecoleSql', '$passwordHash', 'polyloveur')";

                        mysqli_query($bdd, $insertQuery);
                        echo "<p class='text-fond'>Votre compte a bien été créé. Vous pouvez maintenant vous connecter <a class='text-fond fw-bold' href='formulaire.html'>ici</a>.</p>";
                    }

                    mysqli_free_result($result);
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