<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica</title>      
</head>
<body>
    <?php
    $usuarios=[["usuario"=>"juanperez1","clave"=>"abcd1234"],
    ["usuario"=>"mariaperez1","clave"=>"abcd5678"]];
    if ($_POST) {
        $usuario=$_POST['usuario'];
        $clave=$_POST['clave'];
        $coincide=false;
        $i=0;
        while ($i < count($usuarios) && !$coincide) {
            if ($usuarios[$i]["usuario"]==$usuario && $usuarios[$i]["clave"]==$clave) {
                $coincide=true;
            }
            $i++;
        }
        if ($coincide) {
            echo "<h2>Bienvenido $usuario!!</h2>";
        }else {
            echo "<h2>Error. Usuario o contraseña incorrectos</h2>";
        }
    }
    ?>
    <a href="../ejercicio3.html">Volver al Formulario</a>
</body>
</html>