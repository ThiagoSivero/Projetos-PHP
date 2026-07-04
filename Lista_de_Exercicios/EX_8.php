<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Divisao</title>
</head>
<body>
    <h1>DIVISAO</h1>

    <form action="index.php" method="get">
    Numero 1: <input type="number" name ="n1"><br><br>
    Numero 2: <input type="number" name ="n2"><br><br>
    <input type="submit" name="submit" value = "Calcular">
    </form>

     
    <?php

    if (isset($_GET['n1']) && isset($_GET['n2'])) {

        $n1 = $_GET['n1'];
        $n2 = $_GET['n2'];

        function calcularDivisao($n1, $n2) {
            $divisao = $n1 / $n2;
            return $divisao; 
        }

        $divisao = calcularDivisao($n1, $n2);

        echo "O valor da divisão é " .$divisao.".";

    }

    ?>

</body>
</html>
