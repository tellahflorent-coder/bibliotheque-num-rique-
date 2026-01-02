<?php
session_start();

// Le mot de passe que vous avez choisi
$password_admin = "Baliku2025"; 

// On vérifie si "password" (le name du formulaire) existe
if (isset($_POST['password'])) {
    if ($_POST['password'] === $password_admin) {
        $_SESSION['admin_connecte'] = true;
        header("Location: gestion.php"); // Redirection vers le tableau de bord
        exit();
    } else {
        // Redirection vers login avec un message d'erreur
        header("Location: login.php?erreur=1");
        exit();
    }
} else {
    // Si on arrive ici sans avoir posté le formulaire
    header("Location: login.php");
    exit();
}