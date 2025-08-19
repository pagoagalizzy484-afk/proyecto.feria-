<?php
require("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $estado = "ACTIVO"; // estado por defecto

    if (empty($correo) || empty($password)) {
        die("Todos los campos son obligatorios.");
    }

    // Verificar si el correo ya existe
    $query_check = "SELECT id FROM tbl_usuario WHERE correo = ?";
    $stmt = mysqli_prepare($conexion, $query_check);
    mysqli_stmt_bind_param($stmt, "s", $correo);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        die("El correo ya está registrado.");
    }
    mysqli_stmt_close($stmt);

    // Insertar usuario sin encriptar la contraseña
    $query_insert = "INSERT INTO tbl_usuario (correo, password, estado) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $query_insert);
    mysqli_stmt_bind_param($stmt, "sss", $correo, $password, $estado);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conexion);
        // Redirigir a login con éxito
        header("Location: http://localhost/trabajo_feria/login.html");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($conexion);
        die("Error al registrar el usuario.");
    }
} else {
    die("Método no permitido.");
}
?>
