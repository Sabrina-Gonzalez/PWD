<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo Text</title>
</head>
<body>
    <?php
    $dir = 'archivos_txt/'; 
    if (!is_dir($dir)) {
    mkdir($dir, 0777, true); // crea la carpeta
    }
    if ($_FILES['archivo']["error"] == 0) {
        $nombre=$_FILES['archivo']['name'];
        $carpeta_temp=$_FILES['archivo']['tmp_name'];

        // separa el nombre por puntos
        $partes = explode('.', $nombre);
        // toma la última parte (lo que está después del último punto)
        $extension = strtolower(end($partes));
        $extensionValidas=["txt"];
        if (!in_array($extension,$extensionValidas)) {
            echo "<h2>Error solo se permiten archivos .txt</h2>";
        }elseif (!copy($carpeta_temp,$dir.$nombre)) {
                echo "<h2>Error: no se pudo cargar el archivo</h2>";
            }else {
                echo "<h4>Archivo copiado con exito</h4>";
                $texto=file_get_contents($dir.$nombre);
                echo "<form>
                <textarea rows='15' cols='80'>$texto</textarea>
                </form>";
            }
        }else {
            echo "<h2>No se pudo acceder al archivo temporal<h2>";
        }
    ?>
    <br><a href="../tp3ejercicio2.html">Volver atras</a>
</body>
</html>