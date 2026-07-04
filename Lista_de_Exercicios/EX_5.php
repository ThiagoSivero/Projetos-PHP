<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valor por gênero</title>
</head>
<body>

<h1>Calcule o valor pelo seu gênero!</h1><br>

    <form action="index.php" method="get">

        Escolha gênero Feminino(F) ou Masculino(M): <input type="text" name="genero"><br><br>

        Valor do Produto: <input type="number" name="valor"><br><br>
        <input type="submit" name="submit" value="Calcular"><br><br>
    </form>

    <?php
        if (isset($_GET['genero']) && isset($_GET['valor'])) {
            // Declarando variáveis
            $genero = $_GET['genero'];
            $valor = $_GET['valor'];

            // Ver o gênero
            if ($genero == "M" || $genero == "F") {

                // Valor MAsculino
                if ($genero == "M") {
                    $valorF = $valor - ($valor * 0.05);

                echo "O Valor do produto é de R$ " .$valorF. " para pessoas do gênero masculino!";
                } 
                
                // Valor Feminino
                else if ($genero == "F") {
                    $valorF = $valor - ($valor * 0.13);

                echo "O Valor do produto é de R$ " .$valorF. " para pessoas do gênero feminino!";
                }
            } else {
                echo "Gênero inválido! Coloque gênero F ou M!";
            }}
    ?>
</body>
</html>
