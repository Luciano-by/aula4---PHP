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

    if($n > 50){
        echo "$n é maior que 50";
    } elseif($n == 50){
        echo "$n é igual 50";
    } else{
        echo "$n é menor que 50";
    }

    // resolver aqui
}
?>
</body>
</html>