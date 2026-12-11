<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "admin") {
    header("Location: login.php");
    exit;
}

include("conexion.php");

if (isset($_POST['id_eliminar'])) {

    $id = $_POST['id_eliminar'];

    $consulta = mysqli_prepare($conexion, "DELETE FROM aplicaciones WHERE id = ?");

    mysqli_stmt_bind_param($consulta, "i", $id);

    if (mysqli_stmt_execute($consulta)) {
    header("Location: aplicaciones.php?eliminado=1");
    exit;
} else {
        echo "Error al eliminar la aplicacion.";
    }
}

if (isset($_POST['nombre']) && isset($_POST['tipo'])) {

    $nombre = trim($_POST['nombre']);
    $tipo = $_POST['tipo'];
    $descripcion = trim($_POST['descripcion']);
    if ($nombre == "") {
    $_SESSION['nombre_temporal'] = $nombre;
    $_SESSION['tipo_temporal'] = $tipo;
    $_SESSION['descripcion_temporal'] = $descripcion;

    header("Location: aplicaciones.php?error=nombre");
    exit;
}
if ($tipo != "Productiva" && $tipo != "No productiva") {
    $_SESSION['nombre_temporal'] = $nombre;
    $_SESSION['tipo_temporal'] = $tipo;
    $_SESSION['descripcion_temporal'] = $descripcion;

    header("Location: aplicaciones.php?error=tipo");
    exit;
}
if (!isset($error)) {

    $consulta = mysqli_prepare($conexion, "INSERT INTO aplicaciones (nombre, tipo, descripcion) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($consulta, "sss", $nombre, $tipo, $descripcion);

    if (mysqli_stmt_execute($consulta)) {
        header("Location: aplicaciones.php?guardado=1");
        exit;
    } else {
        echo "Error al guardar la aplicacion.";
    }

}

}
$consulta = mysqli_query($conexion, "SELECT * FROM aplicaciones");
$nombre_temporal = "";
$tipo_temporal = "";
$descripcion_temporal = "";

if (isset($_SESSION['nombre_temporal'])) {
    $nombre_temporal = $_SESSION['nombre_temporal'];
    $tipo_temporal = $_SESSION['tipo_temporal'];
    $descripcion_temporal = $_SESSION['descripcion_temporal'];

    unset($_SESSION['nombre_temporal']);
    unset($_SESSION['tipo_temporal']);
    unset($_SESSION['descripcion_temporal']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrar aplicaciones</title>
    <link rel="stylesheet" href="css/estilos.css?v=3">
</head>
<body>

    <header>
        <h1>Administrar aplicaciones moviles</h1>
        <p>Registro de aplicaciones del sistema</p>
    </header>

    <nav>
    <button id="botonMenu">Menu</button>

    <section id="opcionesMenu" style="display: none;">
        <a href="dashboard.php">Inicio</a>
        <a href="aplicaciones.php" class="activo">Aplicaciones</a>
        <a href="reportes.php">Reportes</a>
        <a href="logout.php">Cerrar sesion</a>
    </section>
</nav>

    <main>
        <section>
            <?php
if (isset($_GET['guardado'])) {
    echo "<p>¡La aplicacion se guardo correctamente!</p>";
}
if (isset($_GET['eliminado'])) {
    echo "<p>¡La aplicacion se elimino correctamente!</p>";
}
if (isset($_GET['editado'])) {
    echo "<p>¡La aplicacion se actualizo correctamente!</p>";
}
if (isset($_GET['error']) && $_GET['error'] == "nombre") {
    echo "<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            alert('Por favor, escribe el nombre de la aplicacion.');
            history.replaceState(null, '', 'aplicaciones.php');
        }, 300);
    });
    </script>";
}

if (isset($_GET['error']) && $_GET['error'] == "tipo") {
    echo "<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            alert('Selecciona un tipo de aplicacion valido.');
            history.replaceState(null, '', 'aplicaciones.php');
        }, 300);
    });
    </script>";
}
?>
            <h2>Agregar aplicacion</h2>

            <br>

<h2>Aplicaciones registradas</h2>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Tipo</th>
        <th>Descripcion</th>
        <th>Acciones</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta)) {
    ?>

        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['tipo']; ?></td>
            <td><?php echo $fila['descripcion']; ?></td>
            <td>
    <a class="boton-editar" href="editar_aplicaciones.php?id=<?php echo $fila['id']; ?>">Editar</a>

    <form action="aplicaciones.php" method="POST" onsubmit="return confirm('¿Estas seguro de que deseas eliminar esta aplicacion?');" style="display: inline;">

        <input type="hidden" name="id_eliminar" value="<?php echo $fila['id']; ?>">

        <button type="submit">Eliminar</button>

    </form>
</td>
        </tr>

    <?php
    }
    ?>

</table>

            <form action="aplicaciones.php" method="POST" novalidate>

    <label>Nombre de la aplicacion:</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre_temporal); ?>" required>

    <br><br>

    <label>Tipo de aplicacion:</label>
    <select name="tipo" required>
        <option value="">Selecciona una opcion</option>
        <option value="Productiva" <?php if ($tipo_temporal == "Productiva") echo "selected"; ?>>Productiva</option>
        <option value="No productiva" <?php if ($tipo_temporal == "No productiva") echo "selected"; ?>>No productiva</option>
    </select>

    <br><br>

    <label>Descripcion:</label>
    <input type="text" name="descripcion" value="<?php echo htmlspecialchars($descripcion_temporal); ?>">

    <br><br>

    <button type="submit">Guardar aplicacion</button>

</form>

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