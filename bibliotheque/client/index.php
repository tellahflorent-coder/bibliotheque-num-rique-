<?php 
include '../connexion.php'; 
try {
    // Récupération des 4 derniers livres
    $sql_last = "SELECT id, titre, auteur, image_url FROM livres ORDER BY id DESC LIMIT 4";
    $stmt_last = $pdo->query($sql_last);
    $derniers_livres = $stmt_last->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { 
    $derniers_livres = []; 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - bibliotheque</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Bibliotheque Numérique</h1>
        <nav class="main-nav">
            <a href="index.php">🏠 Accueil</a>
            <a href="liste_lecture.php" class="btn-liste">⭐ Ma Liste</a>
           
        </nav>
    </header>
    
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h2>Votre Bibliothèque Numérique</h2>
            <p>Accédez à des milliers d'ouvrages et ressources numériques en un instant.</p>
            
            <div class="recherche-formulaire" style="margin-top: 30px;">
                <form method="GET" action="results.php"> 
                    <div class="search-group" style="position:relative; display: flex; gap: 10px; justify-content: center;">
                        <input type="text" name="query" id="search-input" 
                               placeholder="Rechercher par Titre ou Auteur..." 
                               autofocus autocomplete="off" 
                               style="width: 100%; max-width: 400px; padding: 15px; border-radius: 8px; border: none;">
                        <button type="submit" class="btn-modifier" style="background-color: #0056b3; border: none; padding: 15px 25px;">Rechercher</button>
                        <div id="suggestions-box"></div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <main>
        <div class="action-buttons-home" style="text-align:center; margin-bottom:50px;">
            <a href="results.php" class="btn-catalogue-complet" style="background-color: #34495e; color: white; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: bold;">
                 Parcourir tout le catalogue
            </a>
        </div>

        <section class="catalogue-accueil">
            <h3 style="text-align: center; font-size: 1.8rem; margin-bottom: 30px; color: #2c3e50;">Nos dernières nouveautés</h3>
            
            <?php if (!empty($derniers_livres)): ?>
                <div class="liste-resultats">
                    <?php foreach ($derniers_livres as $livre): ?>
                    <div class="carte-livre">
                        <div class="image-container">
                            <img src="../<?= htmlspecialchars($livre['image_url'] ?? 'uploads/default.jpg') ?>" alt="Couverture">
                        </div>
                        <div class="details-mini">
                            <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                            <p><em><?= htmlspecialchars($livre['auteur']) ?></em></p>
                            <a href="details.php?id=<?= $livre['id'] ?>" class="btn-details">Consulter</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align:center;">Aucun livre n'est disponible pour le moment.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <span class="footer-logo">Tflo_design</span>
            <p class="footer-info">
                Votre partenaire pour l'accès au savoir et aux solutions technologiques.
            </p>
            <div class="footer-bottom">
                &copy; 2025 - <strong>Tflo</strong> | Tous droits réservés
            </div>
        </div>
    </footer>

    <script src="search.js"></script> 
</body>
</html>