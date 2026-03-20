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
    $contN = 10;
    $sum = 0;

    while($contN <= $n){
        $sum+=$contN;
        $contN++;
    }
    echo "A soma de 10 até $n é: $sum";


    // resolver aqui
}
?>
</body>
</html>