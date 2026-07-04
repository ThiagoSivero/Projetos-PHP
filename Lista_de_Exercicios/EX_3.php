<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Média</title>
</head>
<body>
    <form action="03.php" method="get">
        Nota 1: <input type="number" name="n1"><br><br>
        Nota 2: <input type="number" name="n2"><br><br>
        Nota 3: <input type="number" name="n3"><br><br>
        <input type="submit" name="submit" value="calcular">
    </form>
    <?php 
    if (isset($_GET['n1']) && isset($_GET['n2']) && isset($_GET['n3'])) {
    $n1 = $_GET['n1'];
    $n2 = $_GET['n2'];
    $n3 = $_GET['n3'];
    function calcularMedia($n1, $n2, $n3) {
        $media = ($n1 + $n2 + $n3)/3;
        return $media;
    }


    $media = calcularMedia($n1, $n2, $n3);
        if ($media >6 and $media <10) {
            echo "Aprovado";
          }
        if ($media >=4 and $media <=6) {
            echo "recuperação";
          }
        elseif ($media <4) {
            echo "Reprovado";
         }
       
}
    ?>
</body>
</html>