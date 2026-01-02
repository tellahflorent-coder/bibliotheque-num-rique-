<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin - Bibliothèque Numérique</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        /* Ajustements spécifiques pour centrer le formulaire verticalement */
        body {
            background-color: #989859ff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background: url('client/images/library-bg.jpg') no-repeat center center/cover;
        }
        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        /* Utilisation de votre classe .form-admin-container pour la cohérence */
        .form-admin-container {
            max-width: 400px; /* Plus étroit pour un login */
            width: 100%;
            margin: 0; 
        }
        .login-header h2 {
            color: #0056b3;
            margin-bottom: 25px;
            text-align: center;
        }
        .error-box {
            background-color: #ffe3e3;
            color: #d12e2e;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="form-admin-container">
            <div class="login-header">
                <h2>Accès Administration</h2>
            </div>

            <?php if (isset($_GET['erreur'])): ?>
                <div class="error-box">Mot de passe incorrect. Veuillez réessayer.</div>
            <?php endif; ?>

            <form action="auth.php" method="POST">
                <div class="input-group">
                    <label for="pass">Mot de passe administrateur</label>
                    <input type="password" name="password" id="pass" placeholder="Entrez le code d'accès" required autofocus>
                </div>

                <button type="submit" class="btn-ajouter" style="width: 100%; padding: 14px; font-weight: bold;">
                    Se connecter
                </button>
            </form>

            <p style="text-align: center; margin-top: 25px;">
                <a href="../client/index.php" class="retour-lien" style="text-decoration: none; color: #666;">
                    ← Retour à la Bibliothèque
                </a>
            </p>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 - <strong>Tflo_design</strong></p>
        </div>
    </footer>

</body>
</html>