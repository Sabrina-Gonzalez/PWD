<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo</title>
    <link rel="stylesheet" href="../css/style7.css">
</head>
<body>
    <?php
    if ($_GET) {
        $numero1=$_GET['operando1'];
        $numero2=$_GET['operando2'];
        $seleccion=$_GET['select'];
        switch ($seleccion) {
            case 'suma':
                $resultado="El resultado es: ".$numero1+$numero2;
                break;
            case 'resta':
                $resultado="El resultado es: ".$numero1-$numero2;
                break;
            case 'multiplicacion':
                $resultado="El resultado es: ".$numero1*$numero2;
                break;
        }
        echo "<h3>La operacion seleccionada es: $seleccion<br>Numeros ingresados: $numero1 y $numero2<br>$resultado</h3>";
    }else {
        echo "<h3>No se encontraron datos.</h3>";
    }
    ?>
    <a href="../ejercicio7.html">Volver al Formulario</a>
</body>
</html>