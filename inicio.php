<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inicio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Bienvenido <?php echo $_SESSION['usuario']; ?></h2>
        <a href="logout.php" class="btn-cerrar">Cerrar sesión</a>
    </div>

    <div class="contenido-principal">

        <div class="formulario-registro">
            <h3>Registrar datos</h3>

            <form action="guardar.php" method="POST">
                <div class="campo">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="campo">
                    <label>Edad</label>
                    <input type="number" name="edad" required>
                </div>

                <div class="campo">
                    <label>Correo</label>
                    <input type="email" name="correo" required>
                </div>

                <button class="btn-guardar" type="submit">Guardar</button>
            </form>
        </div>

        <div class="tabla-registros">
            <h3>Datos guardados</h3>

            <table class="tabla-datos">
                <tr>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Correo</th>
                </tr>

                <?php
                $resultado = $conexion->query("SELECT * FROM datos");

                while ($row = $resultado->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['nombre']}</td>
                        <td>{$row['edad']}</td>
                        <td>{$row['correo']}</td>
                    </tr>";
                }
                ?>
            </table>
        </div>

    </div>

</div>

</body>
</html>