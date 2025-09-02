<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horas Cursadas</title>
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>
    <?php
    if ($_GET) {
        $horasDinamica=[];
        $lunes=$_GET['lunes'];
        $martes=$_GET['martes'];
        $miercoles=$_GET['miercoles'];
        $jueves=$_GET['jueves'];
        $viernes=$_GET['viernes'];
        $horasDinamica=[$lunes,$martes,$miercoles,$jueves,$viernes];
        $horasTotales=0;
        foreach ($horasDinamica as $unaHora) {
            $horasTotales=$horasTotales+$unaHora;
        }
        echo "<h2>Horas totales que se cursan por semana: $horasTotales horas</h2>";
    }else {
        echo "<h2>No se recibieron datos.</h2>";
    }
    ?>
    <a href="../ejercicio2.html">Volver al Formulario</a>
</body>
</html>