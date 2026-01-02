<?php
session_start();
if (!isset($_SESSION['admin_connecte'])) { header("Location: login.php"); exit(); }

include '../connexion.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $edition = $_POST['maison_edition'];
    $stock = (int)$_POST['nombre_exemplaire'];
    $description = $_POST['description'];
    
    // --- GESTION DE L'IMAGE ---
    $image_path = "uploads/default.jpg"; // Image par défaut

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
        $nom_image = time() . "_" . basename($_FILES['image_file']['name']);
        $destination = "../uploads/" . $nom_image;
        
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destination)) {
            $image_path = "uploads/" . $nom_image;
        }
    }

    try {
        $sql = "INSERT INTO livres (titre, auteur, maison_edition, nombre_exemplaire, description, image_url) 
                VALUES (:titre, :auteur, :edition, :stock, :description, :image)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre' => $titre, 'auteur' => $auteur, 'edition' => $edition,
            'stock' => $stock, 'description' => $description, 'image' => $image_path
        ]);
        header("Location: gestion.php?success=1");
        exit();
    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Livre - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Espace Administration</h1>
        <nav class="main-nav">
            <a href="gestion.php">⬅ Retour Gestion</a>
            <a href="../client/index.php">🌐 Voir le Site</a>
        </nav>
    </header>

    <main>
    <div class="form-admin-container">
        <h2>📚 Ajouter un nouveau livre</h2>
        <p style="color: #666; margin-bottom: 25px;">Remplissez les informations ci-dessous pour enrichir le catalogue de Baliku.</p>

        <?php if ($message): ?> 
            <div class="error-message" style="background: #ffe3e3; color: #d12e2e; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <?= $message ?>
            </div> 
        <?php endif; ?>

        <form action="ajouter.php" method="POST" enctype="multipart/form-data">
            
            <div class="input-group">
                <label for="titre">Titre du livre</label>
                <input type="text" id="titre" name="titre" placeholder="Ex: Le Petit Prince" required>
            </div>

            <div class="input-group">
                <label for="auteur">Auteur</label>
                <input type="text" id="auteur" name="auteur" placeholder="Ex: Antoine de Saint-Exupéry" required>
            </div>

            <div class="input-group">
                <label for="maison_edition">Maison d'édition</label>
                <input type="text" id="maison_edition" name="maison_edition" placeholder="Ex: Gallimard">
            </div>

            <div class="input-group">
                <label for="nombre_exemplaire">Nombre d'exemplaires en stock</label>
                <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" value="1" min="0" required>
            </div>

            <div class="input-group">
                <label for="image_file">Image de couverture</label>
                <input type="file" id="image_file" name="image_file" accept="image/*" style="padding: 10px; border: 1px dashed #ccc; background: #fafafa; cursor: pointer;">
            </div>

            <div class="input-group">
                <label for="description">Résumé ou Description</label>
                <textarea id="description" name="description" rows="5" placeholder="Écrivez un court résumé du livre ici..."></textarea>
            </div>

            <button type="submit" class="btn-ajouter" style="width: 100%; padding: 16px; font-size: 16px; margin-top: 10px;">
                ➕ Insérer dans la Bibliothèque
            </button>

        </form>
    </div>
</main>

    <footer>
        <p>&copy; 2025 - Panel Admin | Tflo_design</p>
    </footer>
</body>
</html>