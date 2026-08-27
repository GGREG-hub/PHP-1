<?php
// index.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercices PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <!-- ========== EXERCICE 2 ========== -->
        <div class="exercice">
            <h2>EXERCICE 2 : Vérification du mot de passe</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exercice2'])) {
                $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '';
                $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

                if ($motDePasse === '3XrZ') {
                    echo '<div class="success">Bonjour 007</div>';
                } else {
                    echo '<div class="error">erreur de mot de passe !</div>';
                }
            }
            ?>
            <form method="POST">
                <input type="hidden" name="exercice2" value="1">
                <label>Utilisateur :</label>
                <input type="text" name="nom" required>
                <label>Mot de passe :</label>
                <input type="password" name="mot_de_passe" required>
                <input type="submit" value="Envoyer">
            </form>
        </div>
</body>
</html>