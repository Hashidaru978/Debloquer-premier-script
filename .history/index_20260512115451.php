<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Ma page web</title>
    </head>
    <body>
        <h1>Bienvenue sur ma page web</h1>
        <h4><?php $nom = "Sayed Joe";
        date_default_timezone_set('Africa/Abidjan');
        echo "Je m'appelle $nom"; ?></h4>
        <p>Aujourd'hui nous sommes le <?php echo date('d/m/Y h:i:s'); ?>.</p>
    </body>
</html>