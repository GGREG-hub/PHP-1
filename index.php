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
    <div class="container">
        <h1>Exercices PHP</h1>

        <!-- ========== EXERCICE 1 ========== -->
        <div class="exercice">
            <h2>EXERCICE 1 : Calcul de l'âge</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exercice1'])) {
                $annee = isset($_POST['annee']) ? (int)$_POST['annee'] : 0;
                $mois = isset($_POST['mois']) ? (int)$_POST['mois'] : 0;
                $jour = isset($_POST['jour']) ? (int)$_POST['jour'] : 0;

                if ($annee && $mois && $jour) {
                    $dateNaissance = "$annee-$mois-$jour";
                    $dateAujourdhui = date('Y-m-d');
                    $age = date_diff(date_create($dateNaissance), date_create($dateAujourdhui))->y;

                    echo '<div class="result">Votre âge est : <strong>' . $age . ' ans</strong></div>';
                } else {
                    echo '<div class="error">Veuillez remplir tous les champs.</div>';
                }
            }
            ?>
            <form method="POST">
                <input type="hidden" name="exercice1" value="1">
                <label>Date de naissance (format aaaa/mm/jj) :</label>
                <div class="date-inputs">
                    <input type="number" name="annee" placeholder="Année" min="1900" max="2026" required>
                    <input type="number" name="mois" placeholder="Mois" min="1" max="12" required>
                    <input type="number" name="jour" placeholder="Jour" min="1" max="31" required>
                </div>
                <input type="submit" value="Envoyer">
            </form>
        </div>
</body>
</html>
