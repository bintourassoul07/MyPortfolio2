<?php
/**
 * Fichier de sécurisation des accès (auth.php)
 * À inclure en haut de chaque page de l'administration.
 */

// On démarre la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de sécurité : 
// Si la variable admin_id n'existe pas dans la session, 
// l'utilisateur n'est pas connecté.
if (!isset($_SESSION['admin_id'])) {
    // On le redirige vers la page de connexion
    // Ajuste le chemin "../connexion.php" si ton fichier connexion.php 
    // n'est pas situé un dossier au-dessus.
    header('Location: ../connexion.php');
    exit(); // Très important pour arrêter l'exécution du script
}

/**
 * Fonction utilitaire de protection contre les failles XSS (Cross-Site Scripting).
 * Utilise cette fonction pour afficher n'importe quelle donnée provenant de la base.
 * Exemple : echo e($message['nom']);
 */
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>