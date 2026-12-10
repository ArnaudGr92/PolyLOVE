<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: ./../connexion.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./../profil.php');
    exit;
}

// Récupérer les infos dans le post du form
$prenom          = trim($_POST['prenom'] ?? "");
$nom             = trim($_POST['nom'] ?? "");
$bio             = trim($_POST['bio'] ?? "");
$date_naissance  = trim($_POST['date_naissance'] ?? "");
$ville           = trim($_POST['ville'] ?? "");
$ecole_id        = trim($_POST['ecole_id'] ?? "");
$filiere         = trim($_POST['filiere'] ?? "");
$promo           = trim($_POST['promo'] ?? "");
$genre           = trim($_POST['genre'] ?? "");
$genre_recherche = trim($_POST['genre_recherche'] ?? "");
$interetsChoisis = $_POST['interets'] ?? [];

if ($prenom === "" || $nom === "" || $date_naissance === "" || $ecole_id === "" || $genre === "") {
    header('Location: ./../profil.php?erreur=champs');
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'db';
$user = "app_user";
$pass = "app_password";
$base = "polymatch";

$bdd = null;

try {
    $bdd = mysqli_connect($host, $user, $pass, $base);
    mysqli_set_charset($bdd, "utf8mb4");

    // Escape
    $numero_etudiant = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);
    $prenom          = mysqli_real_escape_string($bdd, $prenom);
    $nom             = mysqli_real_escape_string($bdd, $nom);
    $bio             = mysqli_real_escape_string($bdd, $bio);
    $date_naissance  = mysqli_real_escape_string($bdd, $date_naissance);
    $ville           = mysqli_real_escape_string($bdd, $ville);
    $ecole_id        = (int) $ecole_id;
    $filiere         = mysqli_real_escape_string($bdd, $filiere);
    $promo           = mysqli_real_escape_string($bdd, $promo);
    $genre           = mysqli_real_escape_string($bdd, $genre);
    $genre_recherche = mysqli_real_escape_string($bdd, $genre_recherche);

    // Début de la transaction
    mysqli_begin_transaction($bdd);

    // 1. Mise à jour du profil
    $query = "UPDATE utilisateurs 
              SET prenom='$prenom', nom='$nom', bio='$bio', date_naissance='$date_naissance', 
                  ville='$ville', ecole_id=$ecole_id, filiere='$filiere', promo='$promo', 
                  genre='$genre', genre_recherche='$genre_recherche' 
              WHERE numero_etudiant='$numero_etudiant'";
    mysqli_query($bdd, $query);

    // 2. Suppression des anciens centres d'intérêt
    $query_delete = "DELETE FROM utilisateur_interets WHERE utilisateur_numero = '$numero_etudiant'";
    mysqli_query($bdd, $query_delete);

    // 3. Insertion des nouveaux centres d'intérêt
    if (!empty($interetsChoisis) && is_array($interetsChoisis)) {
        foreach ($interetsChoisis as $interet_id) {
            $id_clean = (int) $interet_id;
            if ($id_clean > 0) {
                $query_insert = "INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES ('$numero_etudiant', $id_clean)";
                mysqli_query($bdd, $query_insert);
            }
        }
    }

    // Validation définitive en base
    mysqli_commit($bdd);
    mysqli_close($bdd);

    header('Location: ./../profil.php?success=profil');
    exit;

} catch (Throwable $e) {
    if ($bdd instanceof mysqli) {
        try {
            mysqli_rollback($bdd);
        } catch (Throwable $rollbackError) {
            // Ignoré si l'erreur a eu lieu avant le début de la transaction
        }
        mysqli_close($bdd);
    }

    header('Location: ./../profil.php?erreur=profil');
    exit;
}
?>