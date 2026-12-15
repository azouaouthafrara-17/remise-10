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
    if (isset($_POST['montant'])) {
        $montant = $_POST['montant'];
        $remise = $montant * 0.10;

        echo "La remise est de : " . $remise . " €";
    }
    ?>

</body>
</html>