<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Espace Privé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Bienvenue</h1>
            <p class="subtitle">Veuillez vous identifier pour continuer</p>
            
            <form action="traitement.php" method="POST">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                </div>
                
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom">
                </div>
                
                <div class="form-group">
                    <label for="login">Identifiant (Login)</label>
                    <input type="text" id="login" name="login" >
                </div>
                
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-submit">Se connecter</button>
            </form>
        </div>
    </div>
</body>
</html>
