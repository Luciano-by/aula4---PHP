<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX 2</title>
</head>


<body>
<form method="POST">
    Número: <input type="number" name="n">
    <input type="submit" value="Enviar">
</form>

<?php
if(isset($_POST["n"])){

    $n = $_POST["n"];
    $contN = 1;

    while($contN <= $n){
        // echo $contN . "<br>";
        $contN++;
    }
    $contN -= 2;
    echo "Existem $contN numeros menores que $n";

    // resolver aqui
}
?>
</body>
</html>