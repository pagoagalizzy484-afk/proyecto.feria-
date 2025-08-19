<?php
require("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitizar datos del formulario
    $nombre          = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $numero_id       = mysqli_real_escape_string($conexion, $_POST['numero_id']);
    $numero_telefono = mysqli_real_escape_string($conexion, $_POST['numero_telefono']);
    $correo          = mysqli_real_escape_string($conexion, $_POST['Correo']);
    $oficio          = mysqli_real_escape_string($conexion, $_POST['oficio']);
    $experiencia     = mysqli_real_escape_string($conexion, $_POST['Experiencia']);
    $descripcion     = mysqli_real_escape_string($conexion, $_POST['Descripción']);
    $disponibilidad  = mysqli_real_escape_string($conexion, $_POST['Disponibilidad']);
    $estado          = mysqli_real_escape_string($conexion, $_POST['Estado']);

    // Carpeta donde se guardarán los archivos
    $directorio = "imagenes/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    // Subida de foto
    $ruta_foto = NULL;
    if (isset($_FILES['Foto']) && $_FILES['Foto']['error'] == UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['Foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ["jpg","jpeg","png"])) {
            $ruta_foto = $directorio . "foto_" . time() . "." . $ext;
            move_uploaded_file($_FILES['Foto']['tmp_name'], $ruta_foto);
        }
    }

    // Insertar en BD (usando los mismos nombres de columnas que tu tabla)
    $sql = "INSERT INTO tbl_proveedor 
        (nombre, numero_id, numero_telefono, Correo, oficio, Experiencia, Descripción, Disponibilidad, Foto, estado)
        VALUES 
        ('$nombre', '$numero_id', '$numero_telefono', '$correo', '$oficio', '$experiencia', '$descripcion', '$disponibilidad', '$ruta_foto', '$estado')";

    if (mysqli_query($conexion, $sql)) {
        echo "<h3>✅ Proveedor guardado exitosamente.</h3>";
        echo "<a href='http://localhost/trabajo_feria/index.html'>Volver al inicio</a>";
    } else {
        echo "❌ Error: " . mysqli_error($conexion);
    }
}
?>
