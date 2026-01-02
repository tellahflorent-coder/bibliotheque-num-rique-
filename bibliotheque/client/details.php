<?php
include '../connexion.php';
$livre = null;
$erreur = "";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $livre_id = (int)$_GET['id'];
    try {
        $sql = "SELECT id, titre, auteur, maison_edition, description, nombre_exemplaire, image_url 
                FROM livres WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $livre_id]);
        $livre = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$livre) { $erreur = "Livre introuvable dans le catalogue."; }
    } catch (PDOException $e) {
        $erreur = "Erreur : " . $e->getMessage();
    }
} else {
    $erreur = "Identifiant de livre invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $livre ? htmlspecialchars($livre['titre']) : "Détails" ?> - Bibliothèque Numérique</title>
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
    <main class="details-container">
        <p class="retour-lien"><a href="index.php">🔍 Retour à la Recherche</a></p>
        <?php if ($erreur): ?>
            <p class="error-message"><?= $erreur ?></p>
        <?php elseif ($livre): ?>
            <section class="detail-livre">
                <div class="image-box">
                    <img src="../<?= htmlspecialchars($livre['image_url'] ?? 'images/default.jpg') ?>" alt="Couverture">
                </div>
                <div class="info-box">
                    <h2><?= htmlspecialchars($livre['titre']) ?></h2>
                    <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
                    <p><strong>Édition :</strong> <?= htmlspecialchars($livre['maison_edition']) ?></p>
                    <p><strong>Exemplaires :</strong> <?= (int)$livre['nombre_exemplaire'] ?></p>
                    <h3>Description</h3>
                    <p class="description-texte"><?= nl2br(htmlspecialchars($livre['description'])) ?></p>
                    <div class="actions">
                        <a href="liste_lecture.php?action=ajouter&livre_id=<?= $livre['id'] ?>" class="btn-action">⭐ Ajouter à ma Liste</a>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <div class="footer-content">
            <span class="footer-logo">Bibliothèque Numérique</span>
            <p class="footer-info">
                Un service de <strong>Tflo design</strong>.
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