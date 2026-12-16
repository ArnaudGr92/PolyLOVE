<?php

require_once __DIR__ . '/../includes/verifUtilisateur.php';

// Vérifie que la requête provient bien d'un formulaire POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../polyRdv.php');
    exit;
}

$rdvId = filter_input(INPUT_POST, 'rdv_id', FILTER_VALIDATE_INT); //controle et format en int 
$decision = $_POST['decision'] ?? ''; // 'accepte' ou 'refuse'

// Vérifie que l'ID est valide et que la décision correspond bien aux valeurs autorisées de l'ENUM
if (!$rdvId || $rdvId <= 0 || !in_array($decision, ['accepte', 'refuse'], true)) {
    header('Location: ../polyRdv.php');
    exit;
}

require_once __DIR__ . '/../includes/bdd.php';

$numEtudiant = (string) $_SESSION['numero_etudiant'];

// Met à jour le statut uniquement si l'utilisateur connecté est bien l'invité et que le RDV est en attente
$sql = "UPDATE rendez_vous 
        SET statut = ? 
        WHERE id = ? 
          AND utilisateur_invite = ? 
          AND statut = 'en_attente'";

$stmt = mysqli_prepare($bdd, $sql);

$updated = false;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sis', $decision, $rdvId, $numEtudiant);
    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        $updated = true;
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($bdd);

// Redirection vers la page des rendez-vous
header('Location: ../polyRdv.php' . ($updated ? '?success=' . urlencode($decision) : ''));
exit;

?>