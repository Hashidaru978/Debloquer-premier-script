<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <?php

$nombre = readline("Entrez un nombre : ");

if($nombre % 3 == 0 && $nombre % 5 == 0){

    echo "Le nombre est multiple de 3 et de 5";

}else{

    echo "Le nombre n'est pas multiple de 3 et de 5";
}

?>

?>
</body>
</html>