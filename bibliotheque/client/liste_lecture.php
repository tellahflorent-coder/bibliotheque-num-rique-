<?php
session_start();
include '../connexion.php';
if (!isset($_SESSION['liste_lecture'])) { $_SESSION['liste_lecture'] = []; }
$message_session = "";

if (isset($_GET['action']) && isset($_GET['livre_id'])) {
    $livre_id = (int)$_GET['livre_id'];
    if ($_GET['action'] == 'ajouter') {
        if (!in_array($livre_id, $_SESSION['liste_lecture'])) {
            $_SESSION['liste_lecture'][] = $livre_id;
            $message_session = "Livre ajouté !";
        }
    } elseif ($_GET['action'] == 'supprimer') {
        if (($key = array_search($livre_id, $_SESSION['liste_lecture'])) !== false) {
            unset($_SESSION['liste_lecture'][$key]);
            $_SESSION['liste_lecture'] = array_values($_SESSION['liste_lecture']);
            $message_session = "Livre retiré.";
        }
    }
    header("Location: liste_lecture.php?msg=" . urlencode($message_session));
    exit();
}

$livres_liste = [];
if (!empty($_SESSION['liste_lecture'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['liste_lecture']), '?'));
    $sql = "SELECT id, titre, auteur, image_url FROM livres WHERE id IN ($placeholders) ORDER BY titre ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($_SESSION['liste_lecture']);
    $livres_liste = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma Liste - Bibliothèque Numérique</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Ma Liste de Lecture</h1>
        <nav class="main-nav">
            <a href="index.php">🏠 Accueil</a>
        </nav>
    </header>
    <main>
        <p class="retour-lien"><a href="index.php">🔍 Retour</a></p>
        <?php if (!empty($livres_liste)): ?>
            <div class="liste-resultats">
                <?php foreach ($livres_liste as $livre): ?>
                <div class="carte-livre">
                    <div class="image-container">
                        <img src="../<?= htmlspecialchars($livre['image_url'] ?? 'images/default.jpg') ?>" alt="Couverture">
                    </div>
                    <div class="details-mini">
                        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                        <a href="liste_lecture.php?action=supprimer&livre_id=<?= $livre['id'] ?>" class="btn-supprimer">🗑️ Retirer</a>
                        <a href="details.php?id=<?= $livre['id'] ?>" class="btn-details">📖 Voir</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Votre liste est vide.</p>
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