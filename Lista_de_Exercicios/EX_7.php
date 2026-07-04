<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador</title>
</head>
<body>
    <h1>Contador</h1>

    <?php
        // Declaração da variável
        $contador = 2;

        // Laço While para fazer a contagem 
        while ($contador <= 20) {
            echo "$contador <br>";

            // Incremento para contar o próximo número
            $contador = $contador + 2;
        }
    ?>
</body>
</html>