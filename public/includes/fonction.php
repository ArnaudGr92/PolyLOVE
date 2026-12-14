<?php

/**
 * Calcule l'âge en années à partir d'une date de naissance (YYYY-MM-DD).
 */
function calculerAge(?string $dateNaissance): ?int
{
    if (empty($dateNaissance) || $dateNaissance === '0000-00-00') {
        return null;
    }
    try {
        $dob = new DateTime($dateNaissance);
        $now = new DateTime();
        if ($dob > $now) {
            return null;
        }
        return $dob->diff($now)->y;
    } catch (Exception $e) {
        return null;
    }
}

?>