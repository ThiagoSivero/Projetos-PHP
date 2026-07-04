<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Multi Calculos</h1>
    <form action="ex4.php" method="get">
        Número 1: <input type="number" name="num1"><br><br>
        Número 2: <input type="number" name="num2"><br><br>
        Operação: <input type="texto" name="operacao"><br><br>
        <input type="submit" name="submit" value="Calcular"><br><br>
    </form>


    <?php
        // Função principal
            $num1 = $_GET['num1'];
            $num2 = $_GET['num2'];
            $operador = $_GET['operacao'];
            $resultado = 0;

            switch ($operador) {
                case '+':
                    $resultado = $num1 + $num2;
                    break;
                case '-':
                    $resultado = $num1 - $num2;
                    break;
                case '*':
                    $resultado = $num1 * $num2;
                    break;
                case '/':
                    $resultado = $num1 / $num2;
                    break;
                default:
                    echo "Operação inválida.";
            }
            echo "Resultado: " . $resultado . ".";

    ?>
</body>
</html>