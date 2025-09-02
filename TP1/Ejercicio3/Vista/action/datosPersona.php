<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Persona</title>
    <link rel="stylesheet" href="../css/style3.css">
</head>
<body>
    <?php
    if ($_GET) {
        $nombre=$_GET['nombre'];
        $apellido=$_GET['apellido'];
        $edad=$_GET['edad'];
        $direccion=$_GET['direccion'];
        

        $estudios=$_GET['estudio'];
        switch ($estudios) {
            case '1':
                $estudio="no tiene estudios";
                break;
            case '2':
                $estudio="tiene estudios primarios";
                break;
            case '3':
                $estudio="tiene estudios secundarios";
                break;
            default:
                $estudio="";
                break;
        }

        $sexo=$_GET['sexo'];
        switch ($sexo) {
            case 'femenino':
                $sexo="Sexo: femenino.";
                break;
            case 'masculino':
                $sexo="Sexo: masculino";
                break;
            }
            
        $deporte=[];
        $deporte=$_GET['deporte'];
        $cantidad=count($deporte);

        if ($edad >= 18) {
            $mayor="Si";
        }else {
            $mayor="No";
        }
        
        echo "<p>Nombre: $nombre $apellido <br>$sexo<br> Mayor de edad: $mayor <br> Direccion: $direccion <br>Estudio: $estudio<br>
        Deporte: practica $cantidad deportes</p>";
    
    }else {
        echo "<h3>No se encontraron datos.</h3>";
    }
    ?>
    <a href="../ejercicio3.html">Volver al Formulario</a>
</body>
</html>