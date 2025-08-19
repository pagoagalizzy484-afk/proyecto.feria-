<?php
require("conexion.php");

// Obtener el estado desde la URL (ejemplo: consulta_proveedor.php?estado=Educacion)
$estado = isset($_GET['estado']) ? trim($_GET['estado']) : '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta Proveedores</title>
    <link rel="stylesheet" type="text/css" href="estilob.css">
    <style>
        /* Estilo básico para tarjetas */
        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 2em;
            justify-content: center;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 250px;
            text-align: center;
            padding-bottom: 1em;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card h2 {
            margin: 10px 0 5px;
            font-size: 1.2em;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 1em;
            color: #555;
        }

        .btn-card {
            display: inline-block;
            background: #0055ff;
            color: white;
            padding: 0.5em 1.2em;
            border-radius: 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-card:hover {
            background: #003bb5;
        }
    </style>
</head>
<body>
     <!-- Menú de navegación -->
    <header class="menu">
        <nav class="cabezado">
            <div class="logo">
                <img src="http://localhost/trabajo_feria/img/LOGO PROYECTO.jpg" alt="Logo">
            </div>
            <div class="links" id="menuLinks">
                <a href="http://localhost/trabajo_feria/index.html">Inicio</a>
                <!-- Aquí se inyecta contenido según si hay usuario logueado -->
            </div>
        </nav>            
    </header> 

    <!-- Tarjetas de proveedores filtradas -->
    <section class="cards">
        <?php
        if ($estado) {
            $sql = "SELECT * FROM tbl_proveedor WHERE estado = ? ORDER BY id DESC";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "s", $estado);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $foto = !empty($row['Foto']) ? htmlspecialchars($row['Foto']) : 'img/default.jpg';
                    $nombre = htmlspecialchars($row['nombre']);
                    $oficio = htmlspecialchars($row['oficio']);
                    $id = intval($row['id']);
                    echo "
                    <div class='card'>
                        <img src='$foto' alt='Foto de $nombre'>
                        <h2>$nombre</h2>
                        <h3>$oficio</h3>
                        <a href='detalle_proveedor.php?id=$id' class='btn-card'>Ver más</a>
                    </div>
                    ";
                }
            } else {
                echo "<p>No hay proveedores registrados en esta área.</p>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<p>No se especificó un área válida.</p>";
        }
        ?>
    </section>

    <script>
    window.addEventListener("DOMContentLoaded", () => {
        const usuario = localStorage.getItem("usuarioNombre");
        const menu = document.getElementById("menuLinks");

        if (usuario) {
            menu.innerHTML += `
                <span>Hola, ${usuario}</span>
                <button onclick="cerrarSesion()">Cerrar sesión</button>
                <a href="formP.html" class="btn-crear">creer como proveedor</a>
            `;
        } else {
            menu.innerHTML += `
                <a href="http://localhost/trabajo_feria/login.html" id="login">Iniciar sesión</a>
                <a href="http://localhost/trabajo_feria/signup.html" class="btn-crear">Crear cuenta</a>
            `;
        }
    });

    function cerrarSesion() {
        localStorage.removeItem("usuarioNombre");
        window.location.href = "http://localhost/trabajo_feria/index.html";
    }
    </script>
</body>
</html>
