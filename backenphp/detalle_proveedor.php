<?php
require("conexion.php");

// Verificar que se pasó el id por GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

// Consultar proveedor en la BD
$sql = "SELECT * FROM tbl_proveedor WHERE id = $id";
$result = mysqli_query($conexion, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Proveedor no encontrado.");
}

$proveedor = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Proveedor</title>
    <link rel="stylesheet" href="estilo2.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        header {
            background: #0055ff;
            color: white;
            text-align: center;
            padding: 1em;
        }

        main {
            max-width: 600px;
            margin: 2em auto;
            background: white;
            padding: 2em;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        main img {
            width: 250px;
            border-radius: 10px;
            object-fit: cover;
        }

        main h2 {
            margin: 0.5em 0;
        }

        main h3 {
            margin: 0.3em 0;
            color: #555;
        }

        main p {
            text-align: justify;
            margin: 1em 0;
        }

        a.back {
            display: inline-block;
            margin-top: 1em;
            text-decoration: none;
            color: white;
            background: #0055ff;
            padding: 0.5em 1em;
            border-radius: 20px;
            transition: background 0.3s;
        }

        a.back:hover {
            background: #003bb5;
        }
    </style>
</head>
<body>
    <header>
        <h1>Perfil del Proveedor</h1>
    </header>

    <main>
        <?php
            $foto = !empty($proveedor['Foto']) ? $proveedor['Foto'] : 'img/default.jpg';
        ?>
        
        <img src="<?php echo $foto; ?>" alt="Foto de <?php echo $proveedor['nombre']; ?>">
        <h2><?php echo $proveedor['nombre']; ?></h2>
        <h3><?php echo $proveedor['oficio']; ?></h3>
        <p><strong>Teléfono:</strong> <?php echo $proveedor['numero_telefono']; ?></p>
        <p><strong>Correo:</strong> <?php echo $proveedor['Correo']; ?></p>
        <p><strong>Experiencia:</strong> <?php echo $proveedor['Experiencia']; ?></p>
        <p><strong>Disponibilidad:</strong> <?php echo $proveedor['Disponibilidad']; ?></p>
        <p><strong>Descripción:</strong> <?php echo $proveedor['Descripción']; ?></p>
        <p><strong>Estado:</strong> <?php echo $proveedor['estado']; ?></p>

        <!-- BOTÓN VOLVER -->
        <a href="consulta_proveedor.php?estado=<?php echo urlencode($proveedor['estado']); ?>" class="back">← Volver a Proveedores</a>

    </main>
</body>
</html>
