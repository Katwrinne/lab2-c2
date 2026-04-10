<?php
session_start();
include("conexion.php");

$error = "";

if ($_POST) {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM usuarios WHERE usuario='$user' AND password='$pass'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0) {
        $_SESSION['usuario'] = $user;
        header("Location: inicio.php");
    } else {
        $error = "Usuario incorrecto";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="login-box">
        <h2>Iniciar sesión</h2>

        <?php if ($error != ""): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Usuario</label>
                <input type="text" name="usuario" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button class="btn" type="submit">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>