<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "admin") {
    header("Location: login.php");
    exit;
}

include("conexion.php");

$consulta_general = mysqli_query($conexion, "SELECT aplicacion, SUM(horas) AS total_horas FROM respuestas GROUP BY aplicacion ORDER BY total_horas DESC");

$consulta_grafica = mysqli_query($conexion, "SELECT aplicacion, SUM(horas) AS total_horas FROM respuestas GROUP BY aplicacion ORDER BY total_horas DESC");

$etiquetas_grafica = [];
$horas_grafica = [];

while ($fila_grafica = mysqli_fetch_assoc($consulta_grafica)) {
    $etiquetas_grafica[] = $fila_grafica['aplicacion'];
    $horas_grafica[] = $fila_grafica['total_horas'];
}
$consulta_productivas = mysqli_query($conexion, "SELECT respuestas.aplicacion, SUM(respuestas.horas) AS total_horas FROM respuestas INNER JOIN aplicaciones ON respuestas.aplicacion = aplicaciones.nombre WHERE aplicaciones.tipo = 'Productiva' GROUP BY respuestas.aplicacion");

$consulta_no_productivas = mysqli_query($conexion, "SELECT respuestas.aplicacion, SUM(respuestas.horas) AS total_horas FROM respuestas INNER JOIN aplicaciones ON respuestas.aplicacion = aplicaciones.nombre WHERE aplicaciones.tipo = 'No productiva' GROUP BY respuestas.aplicacion");

$consulta_grafica_tipos = mysqli_query($conexion, "SELECT tipo, SUM(horas) AS total_horas FROM respuestas INNER JOIN aplicaciones ON respuestas.aplicacion = aplicaciones.nombre GROUP BY tipo");

$tipos_grafica = [];
$horas_tipos = [];

while ($fila_tipo = mysqli_fetch_assoc($consulta_grafica_tipos)) {
    $tipos_grafica[] = $fila_tipo['tipo'];
    $horas_tipos[] = $fila_tipo['total_horas'];
}
$consulta_edades = mysqli_query($conexion, "SELECT
    CASE
        WHEN edad BETWEEN 1 AND 17 THEN '1 a 17 años'
        WHEN edad BETWEEN 18 AND 25 THEN '18 a 25 años'
        WHEN edad BETWEEN 26 AND 40 THEN '26 a 40 años'
        ELSE '41 años o mas'
    END AS grupo_edad,
    SUM(horas) AS total_horas
    FROM respuestas
    GROUP BY grupo_edad
    ORDER BY MIN(edad)");

$consulta_grafica_edades = mysqli_query($conexion, "SELECT
    CASE
        WHEN edad BETWEEN 1 AND 17 THEN '1 a 17 años'
        WHEN edad BETWEEN 18 AND 25 THEN '18 a 25 años'
        WHEN edad BETWEEN 26 AND 40 THEN '26 a 40 años'
        ELSE '41 años o mas'
    END AS grupo_edad,
    SUM(horas) AS total_horas
    FROM respuestas
    GROUP BY grupo_edad
    ORDER BY MIN(edad)");

    $edades_grafica = [];
$horas_edades = [];

while ($fila_edad = mysqli_fetch_assoc($consulta_grafica_edades)) {
    $edades_grafica[] = $fila_edad['grupo_edad'];
    $horas_edades[] = $fila_edad['total_horas'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reportes estadisticos</title>
    <link rel="stylesheet" href="css/estilos.css?v=3">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <header>
        <h1>Reportes estadisticos</h1>
        <p>Informacion sobre el uso de dispositivos moviles.</p>
    </header>

<nav>
    <button id="botonMenu">Menu</button>

    <section id="opcionesMenu" style="display: none;">
        <a href="dashboard.php">Inicio</a>
        <a href="aplicaciones.php">Aplicaciones</a>
        <a href="reportes.php" class="activo">Reportes</a>
        <a href="logout.php">Cerrar sesion</a>
    </section>
</nav> 

    <main>

        <section>
            <h2>Reportes del sistema</h2>
            <p>Consulta las estadisticas obtenidas de las encuestas.</p>
            <h3>Horas de uso por aplicacion</h3>

<table border="1">
    <tr>
        <th>Aplicacion</th>
        <th>Total de horas</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta_general)) {
    ?>
        <tr>
            <td><?php echo $fila['aplicacion']; ?></td>
            <td><?php echo $fila['total_horas']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>

<h3>Grafica de horas por aplicacion</h3>

<canvas id="graficaGeneral"></canvas>

<script>
const etiquetas = <?php echo json_encode($etiquetas_grafica); ?>;
const horas = <?php echo json_encode($horas_grafica); ?>;

const grafica = document.getElementById('graficaGeneral');

new Chart(grafica, {
    type: 'bar',
    data: {
        labels: etiquetas,
        datasets: [{
    label: 'Horas acumuladas',
    data: horas,
    backgroundColor: '#245a81'
}]
    },
    options: {
        responsive: true
    }
});
</script>

<h3>Grafica de aplicaciones productivas y no productivas</h3>

<canvas id="graficaTipos"></canvas>

<script>
const tipos = <?php echo json_encode($tipos_grafica); ?>;
const horasTipos = <?php echo json_encode($horas_tipos); ?>;

const graficaTipos = document.getElementById('graficaTipos');

new Chart(graficaTipos, {
    type: 'pie',
    data: {
        labels: tipos,
        datasets: [{
    label: 'Horas acumuladas',
    data: horasTipos,
    backgroundColor: ['#de633a', '#245a81']
}]
    },
    options: {
        responsive: true
    }
});
</script>

<h3>Horas de uso en aplicaciones productivas</h3>

<table border="1">
    <tr>
        <th>Aplicacion</th>
        <th>Total de horas</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta_productivas)) {
    ?>
        <tr>
            <td><?php echo $fila['aplicacion']; ?></td>
            <td><?php echo $fila['total_horas']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>
<h3>Horas de uso en aplicaciones no productivas</h3>

<table border="1">
    <tr>
        <th>Aplicacion</th>
        <th>Total de horas</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta_no_productivas)) {
    ?>
        <tr>
            <td><?php echo $fila['aplicacion']; ?></td>
            <td><?php echo $fila['total_horas']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>

<h3>Horas de uso por grupo de edad</h3>

<table border="1">
    <tr>
        <th>Grupo de edad</th>
        <th>Total de horas</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta_edades)) {
    ?>
        <tr>
            <td><?php echo $fila['grupo_edad']; ?></td>
            <td><?php echo $fila['total_horas']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>

<h3>Grafica de horas por grupo de edad</h3>

<canvas id="graficaEdades"></canvas>

<script>
const edades = <?php echo json_encode($edades_grafica); ?>;
const horasEdades = <?php echo json_encode($horas_edades); ?>;

const graficaEdades = document.getElementById('graficaEdades');

new Chart(graficaEdades, {
    type: 'bar',
    data: {
        labels: edades,
        datasets: [{
    label: 'Horas acumuladas',
    data: horasEdades,
    backgroundColor: '#245a81'
}]
    },
    options: {
        responsive: true
    }
});
</script>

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