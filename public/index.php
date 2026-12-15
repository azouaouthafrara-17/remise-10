<?php
require_once __DIR__ . '/../src/Remise.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>

    <h1>Calcul de remise de 10 %</h1>

    <form method="post">
        <label>Montant :</label>
        <input type="number" name="montant"
               min="0" step="0.01" required>
        <button type="submit">Calcul</button>
    </form>

    <?php
    if (isset($_POST['montant']) && is_numeric($_POST['montant']) && $_POST['montant'] >= 0) {
        $remise = new Remise();
        $resultat = $remise->calcul((float) $_POST['montant']);

        echo "La remise est de : " . $resultat . " €";
    }
    ?>

</body>
</html>