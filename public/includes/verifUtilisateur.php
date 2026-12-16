<?php
// Démarre la session uniquement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Non connecté -> redirection vers la page de connexion
if (!isset($_SESSION['numero_etudiant']) || !isset($_SESSION['nom']) ||!isset($_SESSION['prenom']) || !isset($_SESSION['path_img'])) {
    header('Location: /connexion.php');
    exit;
}

// 2. Connecté en tant qu'admin -> redirection vers l'espace admin
if (($_SESSION['role'] ?? '') === 'polyadmin'){
    header('Location: /admin/dashboard.php');
    exit;
}

?>