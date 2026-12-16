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
    $genre === "" ||
    $password === "" ||
    $ecole_id < 1
) {
    header('Location: ../inscription.php?erreur=champs');
    exit;
}

// 3. Connexion et requêtes SQL
require_once __DIR__ . '/../includes/bdd.php';

try {
    // Vérifier que l'école choisie existe bien en base
    $resEcole = mysqli_query($bdd, "SELECT id FROM ecoles WHERE id = $ecole_id LIMIT 1");
    if (!$resEcole || mysqli_num_rows($resEcole) === 0) {
        if ($resEcole) {
            mysqli_free_result($resEcole);
        }
        mysqli_close($bdd);
        header('Location: ../inscription.php?erreur=champs');
        exit;
    }
    mysqli_free_result($resEcole);

    // Échappement des chaînes
    $nomSql           = mysqli_real_escape_string($bdd, $nom);
    $prenomSql        = mysqli_real_escape_string($bdd, $prenom);
    $numEtudiantSql   = mysqli_real_escape_string($bdd, $numero_etudiant);
    $dateNaissanceSql = mysqli_real_escape_string($bdd, $date_naissance);
    $genreSql         = mysqli_real_escape_string($bdd, $genre);
    $passwordSql      = mysqli_real_escape_string($bdd, $password);

    // Vérification si l'utilisateur existe déjà
    $query  = "SELECT numero_etudiant FROM utilisateurs WHERE numero_etudiant = '$numEtudiantSql'";
    $result = mysqli_query($bdd, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        mysqli_free_result($result);
        mysqli_close($bdd);
        header('Location: ../inscription.php?erreur=existant');
        exit;
    }

    if ($result) {
        mysqli_free_result($result);
    }

    // Insertion du nouvel utilisateur
    $insertQuery = "INSERT INTO utilisateurs (
                        numero_etudiant, password, prenom, nom, date_naissance, genre, ecole_id, role
                    ) VALUES (
                        '$numEtudiantSql', '$passwordSql', '$prenomSql', '$nomSql', '$dateNaissanceSql', '$genreSql', $ecole_id, 'polyloveur'
                    )";

    mysqli_query($bdd, $insertQuery);
    mysqli_close($bdd);

    header('Location: ../connexion.php?success=inscription');
    exit;

} catch (mysqli_sql_exception $e) {
    if (isset($bdd) && $bdd) {
        mysqli_close($bdd);
    }
    header('Location: ../inscription.php?erreur=bdd');
    exit;
}