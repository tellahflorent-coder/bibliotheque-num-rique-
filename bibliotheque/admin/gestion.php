




<?php
session_start();
if (!isset($_SESSION['admin_connecte'])) { header("Location: login.php"); exit(); }

include '../connexion.php';
$sql = "SELECT id, titre, auteur, nombre_exemplaire FROM livres ORDER BY id DESC";
$livres = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Admin - Bibliothèque Numérique</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Console Admin</h1>
        <nav class="main-nav">
            <a href="ajouter.php" class="btn-ajouter">+ Ajouter un Livre</a>
            <a href="logout.php" style="background: #dc3545; color: white; padding: 12px 20px; border-radius: 50px; text-decoration: none;">Déconnexion</a>
        </nav>
    </header>

    <main>
        <h2>Inventaire des Livres</h2>
        <table style="width:100%; border-collapse: collapse; margin-top:20px;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding:15px; border-bottom:2px solid #dee2e6;">Titre</th>
                    <th style="padding:15px; border-bottom:2px solid #dee2e6;">Auteur</th>
                    <th style="padding:15px; border-bottom:2px solid #dee2e6;">Stock</th>
                    <th style="padding:15px; border-bottom:2px solid #dee2e6;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $l): ?>
                <tr>
                    <td style="padding:15px; border-bottom:1px solid #eee;"><strong><?= htmlspecialchars($l['titre']) ?></strong></td>
                    <td style="padding:15px; border-bottom:1px solid #eee;"><?= htmlspecialchars($l['auteur']) ?></td>
                    <td style="padding:15px; border-bottom:1px solid #eee;"><?= $l['nombre_exemplaire'] ?></td>
                    <td style="padding:15px; border-bottom:1px solid #eee; display:flex; gap:10px;">
                        <a href="modifier.php?id=<?= $l['id'] ?>" class="btn-modifier">Modifier</a>
                        <a href="supprimer.php?id=<?= $l['id'] ?>" class="btn-supprimer" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer style="background:#2c3e50; color:white; text-align:center; padding:20px; margin-top:50px;">
        <p>&copy; 2025 - Panel Admin T_flo</p>
    </footer>
</body>
</html>