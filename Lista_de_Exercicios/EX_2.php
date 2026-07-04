<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meses do ano</title>
</head>
<body>
    <h1>Meses do ano</h1>
    <form action="index.php" method="get">
        Informe um número equivalente a um mês: <input type="text" name="meses"><br><br>
        <input type="submit" value="Exibir"><br><br>
    </form>

    <?php
        if (isset($_GET['meses'])) {
            $meses = $_GET['meses'];

            switch ($meses){
                case 1:
                    echo "Janeiro.";
                    break;
                case 2:
                    echo "Fevereiro";
                    break;
                case 3:
                    echo "Março";
                    break;
                case 4:
                    echo "Abril";
                    break;
                case 5:
                    echo "maio.";
                    break;
                case 6:
                    echo "junho";
                    break;
                case 7:
                    echo "julho";
                    break;
                case 8:
                    echo "agosto";
                    break;
                case 9:
                    echo "setembro.";
                    break;
                case 10:
                    echo "Outubro";
                    break;
                case 11:
                    echo "Novembro";
                    break;
                case 12:
                    echo "Dezembro";
                    break;
                default:
                    echo "Valor inválido. Digite número de 1 a 12.";
            
            }
        }
    ?>
    
</body>
</html>