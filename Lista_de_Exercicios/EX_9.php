<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volume do piramide</title>
</head>
<body>
    <form action="index.php" method="get">
        Hora: <input type="number" name="hora"><br><br>
        <input type="submit" name="submit" value="Calcular"><br><br>
    </form>

    <?php
        if (isset($_GET['hora'])){
            $hora = $_GET['hora'];

            function calcularMinuto($hora) {
                $minuto = $hora * 60;
                return $minuto;
            }

            $minuto = calcularMinuto($hora);

            echo "A conversão de horas em minutos é " .number_format($minuto). " Min.";
        }
    ?>
    
</body>
</html>
