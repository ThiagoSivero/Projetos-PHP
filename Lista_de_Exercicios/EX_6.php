<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volume do piramide</title>
</head>
<body>
    <form action="index.php" method="get">
        Area da base (cm): <input type="number" name="abase"><br><br>
        Altura (cm): <input type="number" name="altura"><br><br>
        <input type="submit" name="submit" value="Calcular"><br><br>
    </form>

    <?php
        if (isset($_GET['abase']) && isset($_GET['altura'])){
            $abase = $_GET['abase'];
            $altura = $_GET['altura'];

            function calcularVolume($abase, $altura) {
                $volume = $abase * $altura / 3;
                return $volume;
            }

            $volume = calcularVolume($abase, $altura);

            echo "O volume calculado é " .number_format($volume, 2, "," , "."). " cm³.";
        }
    ?>
    
</body>
</html>
