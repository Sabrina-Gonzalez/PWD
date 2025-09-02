<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo</title>
</head>
<body>
    <?php
    $dir = 'archivos/'; 
    if (!is_dir($dir)) {
    mkdir($dir, 0777, true); // crea la carpeta
    }
    if ($_FILES['archivo']["error"] == 0) {
        $nombre=$_FILES['archivo']['name'];
        $carpeta_temp=$_FILES['archivo']['tmp_name'];
        $tamaño=$_FILES['archivo']['size'];

        // separa el nombre por puntos
        $partes = explode('.', $nombre);
        // toma la última parte (lo que esta despues del ultimo punto)
        $extension = strtolower(end($partes));
        $extensionValidas=["docx","pdf","doc"];
        $tamanoMaximo = 2 * 1024 * 1024; // 2 MB

        if (!in_array($extension,$extensionValidas)) {
            echo "<h2>Error solo se permiten archivos .docx o .pdf</h2>";
        }elseif ($tamaño > $tamanoMaximo) {
            echo "<h2>Error el archivo supera el tamaño permitido (2MB)</h2>";
        }else {
            if (!copy($carpeta_temp,$dir.$nombre)) {
                echo "<h2>Error: no se pudo cargar el archivo</h2>";
            }else {
                echo "<h2>Archivo copiado con exito</h2>";
                echo "<a href='./$dir$nombre' target='_blank'>Ver Archivo</a><br>";
            }
        }
    }else {
        echo "<h2>Error no se pudo acceder al archivo temporal</h2>";
    }
    ?>
    <br><a href="../tp3ejercicio1.html">Volver atras</a>
</body>
</html>