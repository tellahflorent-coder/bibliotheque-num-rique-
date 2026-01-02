<?php
session_start();
if (!isset($_SESSION['admin_connecte'])) { header("Location: login.php"); exit(); }

include '../connexion.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        $sql = "DELETE FROM livres WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        // Redirection avec un message de succès (optionnel)
        header("Location: gestion.php?msg=Livre supprimé avec succès");
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: gestion.php");
}
exit();
?>