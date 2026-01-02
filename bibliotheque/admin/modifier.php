<?php
session_start();
if (!isset($_SESSION['admin_connecte'])) { header("Location: login.php"); exit(); }

include '../connexion.php';

// 1. Récupération des données actuelles du livre
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch();
}

// 2. Traitement du formulaire lors de la validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $edition = $_POST['maison_edition'];
    $stock = (int)$_POST['nombre_exemplaire'];
    $description = $_POST['description'];
    
    // Par défaut, on garde l'ancien chemin de l'image
    $image_path = $_POST['ancienne_image']; 

    // Si un nouveau fichier est sélectionné
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
    $nom_image = time() . "_" . basename($_FILES['image_file']['name']);
    $destination = "../uploads/" . $nom_image;
    
    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destination)) {
        $image_path = "uploads/" . $nom_image;
    } else {
        // AJOUTEZ CECI POUR TESTER
        echo "Erreur : Impossible de copier le fichier dans " . $destination;
        exit();
    }
}

    try {
        $sql = "UPDATE livres SET titre = :t, auteur = :a, maison_edition = :e, 
                nombre_exemplaire = :s, description = :d, image_url = :i WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            't' => $titre, 'a' => $auteur, 'e' => $edition,
            's' => $stock, 'd' => $description, 'i' => $image_path, 'id' => $id
        ]);
        header("Location: gestion.php?msg=Livre mis à jour");
        exit();
    } catch (PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier - <?= htmlspecialchars($livre['titre']) ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Modifier un Livre</h1>
        <nav class="main-nav">
            <a href="gestion.php">⬅ Retour à la Gestion</a>
        </nav>
    </header>

    <main>
    <div class="form-admin-container">
        <h2>Modifier l'ouvrage</h2>
        
        <form enctype="multipart/form-data" action="modifier.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $livre['id'] ?>">
            
            <input type="hidden" name="ancienne_image" value="<?= htmlspecialchars($livre['image_url']) ?>">

            <div class="input-group">
                <label>Titre</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required>
            </div>

            <div class="input-row" style="display:flex; gap:15px;">
                <div class="input-group" style="flex:1;">
                    <label>Auteur</label>
                    <input type="text" name="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required>
                </div>
                <div class="input-group" style="flex:1;">
                    <label>Édition</label>
                    <input type="text" name="maison_edition" value="<?= htmlspecialchars($livre['maison_edition']) ?>">
                </div>
            </div>

            <div class="input-group">
                <label>Stock disponible</label>
                <input type="number" name="nombre_exemplaire" value="<?= $livre['nombre_exemplaire'] ?>" required>
            </div>

            <div class="input-group" style="background: #f4f7f6; padding: 20px; border-radius: 8px; border: 1px dashed #0056b3;">
                <label style="color: #0056b3;">📸 Changer la couverture</label>
                <input type="file" name="image_file" accept="image/*" style="margin-top:10px;">
                
                <div style="margin-top: 15px; display: flex; align-items: center; gap: 15px;">
                    <span style="font-size: 0.8em; color: #666;">Actuelle :</span>
                    <img src="../<?= htmlspecialchars($livre['image_url']) ?>" 
                         alt="Couverture" 
                         style="height: 100px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                </div>
            </div>

            <div class="input-group" style="margin-top:20px;">
                <label>Description / Résumé</label>
                <textarea name="description" rows="5"><?= htmlspecialchars($livre['description']) ?></textarea>
            </div>

            <button type="submit" class="btn-modifier" style="width: 100%; padding: 18px; font-weight: bold; font-size: 1.1em; background-color: #008080;">
                Enregistrer les modifications
            </button>
        </form>
    </div>
</main>

    <footer style="background:#2c3e50; color:white; text-align:center; padding:20px; margin-top:50px;">
        <p>&copy; 2025 - Panel Admin T_flo</p>
    </footer>
</body>
</html>