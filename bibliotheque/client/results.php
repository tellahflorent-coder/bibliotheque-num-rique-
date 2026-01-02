<?php
include '../connexion.php';
$query = isset($_GET['query']) ? trim($_GET['query']) : "";
$resultats = [];

if ($query !== "") {
    $sql = "SELECT id, titre, auteur, image_url, nombre_exemplaire FROM livres 
            WHERE titre LIKE :q OR auteur LIKE :q";
    $params = ['q' => "%$query%"];
    $titre_page = "Résultats pour \"$query\"";
} else {
    $sql = "SELECT id, titre, auteur, image_url, nombre_exemplaire FROM livres ORDER BY titre ASC";
    $params = [];
    $titre_page = "Catalogue Complet";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titre_page ?> - Bibliothèque Numérique</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Bibliothèque Numérique</h1>
        <nav class="main-nav">
            <a href="index.php">🏠 Accueil</a>
            <a href="liste_lecture.php" class="btn-liste">⭐ Ma Liste</a>
        </nav>
    </header>
    <main>
        <p class="retour-lien"><a href="index.php">🔍 Nouvelle Recherche</a></p>
        <h2><?= $titre_page ?></h2>
        <div class="liste-resultats">
            <?php foreach ($resultats as $livre): ?>
                <div class="carte-livre">
                    <div class="image-container">
                        <img src="../<?= htmlspecialchars($livre['image_url'] ?? 'images/default.jpg') ?>" alt="Couverture">
                    </div>
                    <div class="details-mini">
                        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                        <p>Auteur : <strong><?= htmlspecialchars($livre['auteur']) ?></strong></p>
                        <p class="stock">Disponibles : <?= (int)$livre['nombre_exemplaire'] ?></p>
                        <a href="details.php?id=<?= $livre['id'] ?>" class="btn-details">Voir les détails</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <footer>
        <div class="footer-content">
            <span class="footer-logo">Bibliothèque Numérique</span>
            <p class="footer-info">
                Un service de <strong>Tflo_design</strong>.
                Votre partenaire pour l'accès au savoir et aux solutions numériques.
            </p>
            <div class="footer-bottom">
                &copy; 2025 - Tous droits réservés | 
                <a href="#" style="color: #bdc3c7; text-decoration: none;">Mentions légales</a>
            </div>
        </div>
    </footer>
</body>
</html>