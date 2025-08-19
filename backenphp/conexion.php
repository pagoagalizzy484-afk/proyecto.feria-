<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$basededatos = "ayuda_click";
$puerto = "3306";

try {
    date_default_timezone_set("America/Tegucigalpa");
    $conexion = mysqli_connect($servidor, $usuario, $clave, $basededatos, $puerto);
    
    if (!$conexion) {
        throw new Exception("No se pudo conectar a la base de datos.");
    }else
    {
        //echo "Conexión exitosa!<br>";
        mysqli_set_charset($conexion,"utf8");
        mysqli_query($conexion,"SET TIME_ZONE='-06:00'");
        mysqli_query($conexion,"SET NAMES 'utf8'");
    }
} catch (\Throwable $th) {
    //throw $th;
}

?>