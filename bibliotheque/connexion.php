<?php
// --- Configuration de la connexion ---
$serveur = "localhost";
$utilisateur = "root"; 
$mot_de_passe = ""; 
// C'est ici que la correction s'applique
$base_de_donnees = "bibliotheque_b"; 

try {
    // Crée une nouvelle instance de PDO
    $pdo = new PDO("mysql:host=$serveur;dbname=$base_de_donnees;charset=utf8", $utilisateur, $mot_de_passe);
    
    // Configure PDO pour signaler les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Test : Supprimez ou commentez cette ligne après le test
    // echo "Connexion à la base de données réussie !"; 

} catch (PDOException $e) {
    // Affiche l'erreur si la connexion échoue
    die("Erreur de connexion : " . $e->getMessage());
}
?>