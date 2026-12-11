<?php
session_start();
include("conexion.php");
if (isset($_POST['usuario']) && isset($_POST['password'])) {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $consulta = mysqli_prepare($conexion, "SELECT * FROM usuarios WHERE usuario = ?");

mysqli_stmt_bind_param($consulta, "s", $usuario);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

$datos = mysqli_fetch_assoc($resultado);

if ($datos && password_verify($password, $datos['password'])) {

    if ($datos['rol'] == "admin") {

        $_SESSION['usuario'] = $datos['usuario'];
        $_SESSION['rol'] = $datos['rol'];

        header("Location: dashboard.php");
        exit;

    } else {

    $_SESSION['usuario'] = $datos['usuario'];
    $_SESSION['rol'] = $datos['rol'];

    header("Location: index.php");
    exit;

}

} else {
    echo "Usuario o contraseña incorrectos.";
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header>
        <h1>Inicio de sesion</h1>
        <p>Acceso al panel de administracion</p>
    </header>

    <main>
        <section>
            <h2>Ingresar</h2>

            <form action="login.php" method="POST">

                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>

                <br><br>

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>

                <br><br>

                <button type="submit">Iniciar sesion</button>

            </form>
        </section>
    </main>

    <footer>
        <p>Proyecto final de Programacion - Quinto Semestre</p>
    </footer>

</body>
</html>