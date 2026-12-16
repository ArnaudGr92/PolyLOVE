<?php
    session_start();
    if( !isset($_SESSION['numero_etudiant']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'polyadmin') {
        header('Location: ../connexion.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyLoveAdmin</title>
</head>
<body>
    <h1>PolyLoveAdmin</h1>
    <p>Page réservée à nos admins</p>
</body>
</html>