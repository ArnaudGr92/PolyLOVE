<?php
require_once __DIR__ . '/../includes/verifUtilisateur.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../matchs.php');
    exit;
}

$numEtudiant = (string) $_SESSION['numero_etudiant'];
$receveur = trim($_POST['receveur'] ?? $_POST['invite'] ?? '');
$date = trim($_POST['date_rdv'] ?? '');
$lieu = trim($_POST['lieu'] ?? '');
$message = trim($_POST['message'] ?? '');

// Vérification des champs obligatoires (date, destinataire et lieu)
if ($date === '' || $receveur === '' || $lieu === '' || $receveur === $numEtudiant) {
    header('Location: ../matchs.php?error=missing_fields');
    exit;
}

// Tronque à 150 caractères maximum pour correspondre au VARCHAR(150) de la table
$lieu = mb_substr($lieu, 0, 150);
// Enregistre NULL si aucune description n'a été saisie
$messageSql = ($message !== '') ? $message : null;

require_once __DIR__ . '/../includes/bdd.php';

$sql = "INSERT INTO rendez_vous (utilisateur_proposeur, utilisateur_invite, date_rdv, lieu, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($bdd, $sql);
if (!$stmt) {
    die('Erreur de préparation SQL : ' . mysqli_error($bdd));
}

mysqli_stmt_bind_param($stmt, 'sssss', $numEtudiant, $receveur, $date, $lieu, $messageSql);

if (!mysqli_stmt_execute($stmt)) {
    die('Erreur SQL : ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($bdd);

header('Location: ../matchs.php?success=rdv');
exit;