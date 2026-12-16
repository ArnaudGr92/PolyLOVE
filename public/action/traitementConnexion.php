<?php
session_start();
$num_etudiant = trim($_POST['num_etudiant'] ?? "");
$password = trim($_POST['password'] ?? "");

if ($num_etudiant === "" || $password === "") {
    header('Location: ../connexion.php?erreur=champs');
    echo "Champs manquants. Veuillez remplir tous les champs.";
    exit;
}

require_once __DIR__ . '/../includes/bdd.php';

// Échappement des chaînes
$numEtudiantSql = mysqli_real_escape_string($bdd, $num_etudiant);
$passwordSql = mysqli_real_escape_string($bdd, $password);

$query = "SELECT * FROM utilisateurs WHERE numero_etudiant= '$numEtudiantSql' AND password='$passwordSql'";

$result = mysqli_query($bdd, $query);

if ($result === false) {
    die("Erreur SQL : " . htmlspecialchars(mysqli_error($bdd), ENT_QUOTES, "UTF-8"));
}
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    //enregistrement de toutes les sessions utiles pour le site
    $_SESSION['numero_etudiant'] = $user['numero_etudiant'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['est_complet'] = $user['est_complet'] ?? false;
    
    if (!empty($user['photo_profil'])) {
        $_SESSION['path_img'] = '/uploads/profils/' . $user['photo_profil'];
    } else {
        $_SESSION['path_img'] = '/images/anonymous_user.png';
    }
    if (($user['role'] ?? '') === 'polyadmin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../accueil.php');
    }
    exit;
} else {
    header('Location: ../connexion.php?erreur=identifiants');
    exit;
}
