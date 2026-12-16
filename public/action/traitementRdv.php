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

$dateObj = DateTime::createFromFormat('Y-m-d', $date);
$dateValide = $dateObj && $dateObj->format('Y-m-d') === $date && $date >= date('Y-m-d');
if (!$dateValide) {
    header('Location: ../matchs.php?error=invalid_date');
    exit;
}

// Tronque à 150 caractères maximum pour correspondre au VARCHAR(150) de la table
$lieu = mb_substr($lieu, 0, 150);
// Enregistre NULL si aucune description n'a été saisie
$messageSql = ($message !== '') ? $message : null;

require_once __DIR__ . '/../includes/bdd.php';

// Vérifier que les deux étudiants ont un PolyMatch mutuel
$sqlCheckMatch = "SELECT 1
                  FROM interactions i1
                  INNER JOIN interactions i2
                      ON i1.utilisateur_source = i2.utilisateur_cible
                     AND i1.utilisateur_cible = i2.utilisateur_source
                  WHERE i1.utilisateur_source = ?
                    AND i1.utilisateur_cible = ?
                    AND i1.est_polyCoeur = 1
                    AND i2.est_polyCoeur = 1
                  LIMIT 1";
$stmtMatch = mysqli_prepare($bdd, $sqlCheckMatch);
$estMatch = false;
if ($stmtMatch) {
    mysqli_stmt_bind_param($stmtMatch, 'ss', $numEtudiant, $receveur);
    mysqli_stmt_execute($stmtMatch);
    mysqli_stmt_store_result($stmtMatch);
    $estMatch = mysqli_stmt_num_rows($stmtMatch) > 0;
    mysqli_stmt_close($stmtMatch);
}

if (!$estMatch) {
    mysqli_close($bdd);
    header('Location: ../matchs.php?error=invalid_match');
    exit;
}

// Empêcher les doublons si un RDV actif existe déjà entre les deux utilisateurs
$sqlCheckRdv = "SELECT 1
                FROM rendez_vous
                WHERE ((utilisateur_proposeur = ? AND utilisateur_invite = ?)
                    OR (utilisateur_proposeur = ? AND utilisateur_invite = ?))
                  AND (statut = 'en_attente' OR (statut = 'accepte' AND date_rdv >= CURDATE()))
                LIMIT 1";
$stmtCheckRdv = mysqli_prepare($bdd, $sqlCheckRdv);
$rdvExiste = false;
if ($stmtCheckRdv) {
    mysqli_stmt_bind_param($stmtCheckRdv, 'ssss', $numEtudiant, $receveur, $receveur, $numEtudiant);
    mysqli_stmt_execute($stmtCheckRdv);
    mysqli_stmt_store_result($stmtCheckRdv);
    $rdvExiste = mysqli_stmt_num_rows($stmtCheckRdv) > 0;
    mysqli_stmt_close($stmtCheckRdv);
}

if ($rdvExiste) {
    mysqli_close($bdd);
    header('Location: ../matchs.php?error=already_exists');
    exit;
}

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