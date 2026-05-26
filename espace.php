<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace Privé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card welcome-box">
            <h1>Bienvenue <?php echo htmlspecialchars($_SESSION['nom']) . " " . htmlspecialchars($_SESSION['prenom']); ?></h1>
            
            <p class="subtitle" style="margin-bottom: 1.5rem;">
                Votre login est : <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>
            </p>
            
            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; margin-bottom: 2rem;">
                <p style="font-size: 0.9rem; color: var(--text-muted);">
                    Date du jour : <?php echo date("d/m/Y"); ?>
                </p>
            </div>
            
            <a href="deconnexion.php" class="logout-link" style="font-weight: 600;">Se déconnecter</a>
        </div>
    </div>
</body>
</html>
