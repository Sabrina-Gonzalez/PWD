<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Pelicula</title>
    <link rel="stylesheet" href="../css/stylecine.css">
</head>
<body>
    <?php
    if ($_POST) {
        $titulo=$_POST['titulo'];
        $actores=$_POST["actores"];
        $director=$_POST["director"];
        $guion=$_POST["guion"];
        $produccion=$_POST["produccion"];
        $anio=$_POST["anio"];
        $nacionalidad=$_POST["nacionalidad"];
        $genero=$_POST["genero"];
        $duracion=$_POST["duracion"];
        $edad=$_POST["edad"];
        switch ($edad) {
            case 'tp':
                $edad= "Todo Publico";
                break;
            case 'm7':
                $edad= "Mayores de 7 años";
                break;
            case 'm18':
                $edad= "Mayores de 18 años";
                break;
            }

        echo "<div class='salida'>
        <label>La pelicula introducida es</label>
        <p><b>Titulo:</b> $titulo</p>
        <p><b>Actores:</b> $actores</p>
        <p><b>Director:</b> $director</p>
        <p><b>Guion:</b> $guion</p>
        <p><b>Produccion:</b> $produccion</p>
        <p><b>Año:</b> $anio</p>
        <p><b>Nacionalidad:</b> $nacionalidad</p>
        <p><b>Genero:</b> $genero</p>
        <p><b>duracion:</b> $duracion</p>
        <p><b>Edad:</b> $edad</p>
        <div class='volver'><a href='../ejercicio4.html'>Volver atras</a></div>
        </div>";
    }else {
        echo "ERROR";
    }
    ?>
    
</body>
</html>