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
    <!-- ========== EXERCICE 3 ========== -->
        <div class="exercice">
            <h2>EXERCICE 3 : Répétition de texte</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exercice3'])) {
                $nombre = isset($_POST['nombre']) ? (int)$_POST['nombre'] : 0;
                if ($nombre > 0) {
                    for ($i = 0; $i < $nombre; $i++) {
                        echo 'je suis trop fort<br>';
                    }
                } else {
                    echo '<div class="error">Veuillez entrer un nombre valide.</div>';
                }
            }
            ?>
            <form method="POST">
                <input type="hidden" name="exercice3" value="1">
                <label>Saisissez un nombre :</label>
                <input type="number" name="nombre" min="1" required>
                <input type="submit" value="Envoyer">
            </form>
        </div>
    </div>
</body>
</html>