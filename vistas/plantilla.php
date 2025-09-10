<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mi Proyecto</title>
    <?php include "includes/header.php"; ?>
</head>



<body>
    <aside>
        <!-- Aquí va tu menú lateral -->
        <h3>Menú</h3>
        <ul>
            <li><a href="plantilla.php?vista=inicio">Inicio</a></li>
            <li><a href="plantilla.php?vista=listado_vehiculos">Vehiculos</a></li>
        </ul>
    </aside>

    <main>
        <?php
        // Cargar la vista dinámica
        if (isset($_GET['vista'])) {
            $vista = $_GET['vista'] . ".php";
            if (file_exists($vista)) {
                include $vista;
            } else {
                echo "<h2>Vista no encontrada</h2>";
            }
        } else {
            include "inicio.php";
        }
        ?>
    </main>
</body>

</html>