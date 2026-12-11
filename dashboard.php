<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel de administracion</title>
    <link rel="stylesheet" href="css/estilos.css?v=3">
</head>
<body>

<header>
    <h1>Panel de administracion</h1>
    <p>Bienvenido al sistema de encuestas moviles</p>
</header>

<nav>
    <button id="botonMenu">Menu</button>

    <section id="opcionesMenu" style="display: none;">
        <a href="dashboard.php" class="activo">Inicio</a>
        <a href="aplicaciones.php">Aplicaciones</a>
        <a href="reportes.php">Reportes</a>
        <a href="logout.php">Cerrar sesion</a>
    </section>
</nav>

    <main>
        <section>
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h2>
            <p>Desde aqui podras administrar las aplicaciones y consultar los reportes.</p>
            <br>

        </section>
    </main>

    <footer>
        <p>Proyecto final de Programacion - Quinto Semestre</p>
    </footer>

<script>
document.getElementById("botonMenu").addEventListener("click", function() {

    let menu = document.getElementById("opcionesMenu");

    if (menu.style.display == "none") {
        menu.style.display = "block";
    } else {
        menu.style.display = "none";
    }

});
</script>

</body>
</html>