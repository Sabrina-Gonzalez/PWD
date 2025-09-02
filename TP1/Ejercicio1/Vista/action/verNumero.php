<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Numero</title>
</head>
<body>
    <?php
    if ($_POST) {
        $numeroForm=$_POST['numero'];
        if ($numeroForm > 0) {
            echo "<h3 class='positivo'>El numero $numeroForm es positivo.</h3>";
        }elseif ($numeroForm < 0) {
            echo "<h3 class='negativo'>El numero $numeroForm es negativo.</h3>";
        }else {
            echo "<h3 class='cero'>El numero $numeroForm es 0.</h3>";
        }
    }else {
        echo "No se recibieron datos.";
    }
    ?>
    <a href="../ejercicio1.html">Volver al Formulario</a>
</body>
</html>