<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $x="PostgreSQL";  
    $y="MySQL";  
    $z=&$x;  
    $x="PHP 5";  
    $y=&$x ;
    echo $x . "<br>";
    echo $y . "<br>";
    echo $z . "<br>";
    ?>
</body>
</html>