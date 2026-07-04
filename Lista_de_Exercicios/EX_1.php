<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comissao</title>
</head>
<body>
    <h1>Comissao</h1>

    <form action="index.php" method="get">
        Valor: <input type="number" name="valor"><br><br>
        <input type="submit" name="submit" value="Calcular"><br><br>

    </form>

    <?php
        if(isset($_GET['valor'])) {
            
            $valor = $_GET['valor'];

            // Função do cálculo da comissão
            function calcularComissao () {
            }

            // Chamada da função para calcular a média
            $comissao = calcularComissao($valor);

            // Verifica aprovação
            if ($valor <= 4000) { 
                $comissao = $valor * 0.05;
                echo "A comissão é " .$comissao. ".";
            }
            else if ($valor <= 8000) {
                $comissao = $valor * 0.08;
                echo "A comissão é " .$comissao. ".";
            }
            else if ($valor >= 12000) {
                $comissao = $valor * 0.12;
                echo "A comissão é " .$comissao. ".";
            }
        }
    ?>
</body>
</html>