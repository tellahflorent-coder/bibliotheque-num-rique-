<?php

include '../connexion.php';


$searchTerm = isset($_GET['term']) ? trim($_GET['term']) : '';

$suggestions = [];


if (!empty($searchTerm)) {
    
    $search_param = "%" . $searchTerm . "%";
    

    $sql = "SELECT DISTINCT titre, auteur FROM livres 
            WHERE titre LIKE :term OR auteur LIKE :term
            LIMIT 10"; 
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['term' => $search_param]);
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

     
        foreach ($resultats as $row) {
            
            if (!in_array($row['titre'], $suggestions)) {
                $suggestions[] = $row['titre'];
            }
            
            if (!in_array($row['auteur'], $suggestions)) {
                $suggestions[] = $row['auteur'];
            }
        }
        
    } catch (PDOException $e) {
       
        $suggestions[] = "Erreur de base de données.";
    }
} 

header('Content-Type: application/json');
echo json_encode(array_values(array_unique($suggestions)));
?>