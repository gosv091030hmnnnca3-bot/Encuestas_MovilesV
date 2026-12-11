<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "admin") {
    header("Location: login.php");
    exit;
}

include("conexion.php");

$id = $_GET['id'];

if (isset($_POST['nombre']) && isset($_POST['tipo'])) {

    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];

    $consulta = mysqli_prepare($conexion, "UPDATE aplicaciones SET nombre = ?, tipo = ?, descripcion = ? WHERE id = ?");

    mysqli_stmt_bind_param($consulta, "sssi", $nombre, $tipo, $descripcion, $id);

    if (mysqli_stmt_execute($consulta)) {
    header("Location: aplicaciones.php?editado=1");
    exit;
} else {
        echo "Error al actualizar la aplicacion.";
    }
}

$consulta = mysqli_prepare($conexion, "SELECT * FROM aplicaciones WHERE id = ?");

mysqli_stmt_bind_param($consulta, "i", $id);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

$aplicacion = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar aplicacion</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header>
        <h1>Editar aplicacion</h1>
    </header>

    <main>
        <section>
            <h2>Modificar datos de la aplicacion</h2>
            <form action="editar_aplicaciones.php?id=<?php echo $id; ?>" method="POST">

    <label>Nombre de la aplicacion:</label>
    <input type="text" name="nombre" value="<?php echo $aplicacion['nombre']; ?>" required>

    <br><br>

    <label>Tipo de aplicacion:</label>
    <select name="tipo" required>
        <option value="Productiva" <?php if ($aplicacion['tipo'] == "Productiva") echo "selected"; ?>>Productiva</option>

        <option value="No productiva" <?php if ($aplicacion['tipo'] == "No productiva") echo "selected"; ?>>No productiva</option>
    </select>

    <br><br>

    <label>Descripcion:</label>
    <input type="text" name="descripcion" value="<?php echo $aplicacion['descripcion']; ?>">

    <br><br>

    <button type="submit">Guardar cambios</button>

</form>

        </section>
    </main>

    <footer>
        <p>Proyecto final de Programacion - Quinto Semestre</p>
    </footer>

</body>
</html>