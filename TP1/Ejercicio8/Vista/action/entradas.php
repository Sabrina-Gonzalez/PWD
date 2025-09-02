<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo Entradas</title>
    <link rel="stylesheet" href="../css/style8.css">
</head>
<body>
    <?php
    if ($_GET) {
        $edad=$_GET['edad'];
        $estudiante=$_GET['estudiante'];
        if ($edad >= 12 && $estudiante=="si") {
            $precio=180;
        }elseif ($estudiante=="si" || $edad < 12) {
            $precio=160;
        }else {
            $precio=300;
        }
        echo "<h3>El precio de la entrada es de: $$precio.";
    }
    ?>
    <a href="../ejercicio8.html">Volver al Formulario</a>
</body>
</html>