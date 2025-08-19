<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "OPTIONS") {
    die();
}

require_once("conexion.php");

$encodeData = file_get_contents('php://input');
$decodeData = json_decode($encodeData, true);

$email = $decodeData['Usuario'] ?? '';
$password = $decodeData['Clave'] ?? '';

$respuesta = [
    "status" => "error",
    "mensaje" => "Credenciales inválidas"
];

try {
    // Consulta usando tu estructura de tabla
    $sql = "SELECT * FROM tbl_usuario 
            WHERE correo = '".$email."' 
            AND password = '".$password."' 
            AND estado = 'ACTIVO'";
    $query = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($query) > 0) {
        $usuario = mysqli_fetch_assoc($query);
        $respuesta = [
            "status" => "exito",
            "nombre" => $usuario['correo'] // Aquí podrías poner otro campo si guardas nombre real
        ];
    }
} catch (\Throwable $th) {
    $respuesta = [
        "status" => "error",
        "mensaje" => "Error en el servidor"
    ];
}

echo json_encode($respuesta);
?>
