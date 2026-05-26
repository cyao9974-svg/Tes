<?php
session_start();

// Vérification de la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données avec $_POST
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $login = $_POST['login'];
    $password = $_POST['mot_de_passe'];

    // Vérification que tous les champs sont remplis
    if (empty($nom) || empty($prenom) || empty($login) || empty($password)) {
        $message = "ERREUR : Tous les champs doivent être remplis.";
        $is_error = true;
    } else {
        // Les informations sont correctes
        $message = "Connexion réussie !";
        $is_error = false;
        
        // Enregistrement dans les variables de session
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        $_SESSION['login'] = $login;
        $_SESSION['connected'] = true;
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traitement...</title>
    <link rel="stylesheet" href="style.css">
    <?php if (!$is_error): ?>
    <meta http-equiv="refresh" content="3;url=espace.php">
    <?php endif; ?>
</head>
<body>
    <div class="container">
        <div class="card text-center">
            <h1><?php echo $is_error ? "Attention" : "Traitement"; ?></h1>
            <p class="subtitle"><?php echo $message; ?></p>

            <?php if (!$is_error): ?>
                <div class="user-info" style="text-align: left; background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <p><strong>Nom :</strong> <?php echo htmlspecialchars($nom); ?></p>
                    <p><strong>Prénoms :</strong> <?php echo htmlspecialchars($prenom); ?></p>
                    <p><strong>Login :</strong> <?php echo htmlspecialchars($login); ?></p>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-muted);">Vous allez être redirigé vers votre espace privé dans 3 secondes...</p>
            <?php else: ?>
                <a href="index.php" class="btn-submit" style="display: block; text-align: center; text-decoration: none;">Retour au formulaire</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
