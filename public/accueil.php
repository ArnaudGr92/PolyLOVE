<?php
    session_start();
    if (!isset($_SESSION['numero_etudiant'])) {
        header('Location: connexion.html');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyLove</title>
</head>
<body>
    <h1>PolyLove</h1>
</body>
</html>