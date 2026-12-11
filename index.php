<?php
session_start();
include("conexion.php");

$consulta_aplicaciones = mysqli_query($conexion, "SELECT * FROM aplicaciones");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['edad']) && $_POST['edad'] != '' &&
        isset($_POST['horas']) && $_POST['horas'] != '' &&
        isset($_POST['aplicacion']) && $_POST['aplicacion'] != '' &&
        isset($_POST['uso']) && $_POST['uso'] != '' &&
        $_POST['edad'] >= 1 && $_POST['edad'] <= 120 &&
        $_POST['horas'] >= 0 && $_POST['horas'] <= 24) {

        $edad = $_POST['edad'];
        $horas = $_POST['horas'];
        $aplicacion = $_POST['aplicacion'];
        $uso = $_POST['uso'];

        if ($aplicacion == "Otra") {
    if (isset($_POST['otra_aplicacion']) && trim($_POST['otra_aplicacion']) != '') {
        $aplicacion = trim($_POST['otra_aplicacion']);
    } else {
        echo "Por favor, escribe el nombre de la aplicación.";
        exit;
    }
}

        $consulta = mysqli_prepare($conexion, "INSERT INTO respuestas (edad, horas, aplicacion, uso) VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param($consulta, "iiss", $edad, $horas, $aplicacion, $uso);

        if (mysqli_stmt_execute($consulta)) {
            header("Location: index.php?guardado=1");
            exit;
        } else {
            echo "Error al guardar la encuesta.";
        }

    } else {
        echo "Por favor, ingresa datos validos en la encuesta.";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuestas Moviles</title>
    <link rel="stylesheet" href="css/estilos.css?v=7">
</head>
<body>

    <header>
        <h1>Encuestas sobre el uso de dispositivos moviles</h1>
        <p>Conoce los habitos de uso del celular.</p>
        <?php
if (isset($_SESSION['usuario'])) {
    echo '<a href="logout.php" class="boton-cerrar">Cerrar sesion</a>';
}
?>
    </header>
<main>

<?php
if (isset($_GET['guardado'])) {
    echo "<p>¡Tu encuesta se guardo correctamente!</p>";
}
?>

    <section>
        <h2>Bienvenido</h2>
        <p>Esta encuesta tiene como objetivo conocer cuanto tiempo utilizan las personas sus dispositivos moviles y sus aplicaciones.</p>
    </section>
    <section>
    <h2>Participa en nuestra encuesta</h2>
    <p>Responde algunas preguntas sobre tus habitos de uso del celular.</p>
    <form action="index.php" method="POST" id="formularioEncuesta" novalidate>

    <label for="edad">¿Cuantos años tienes?</label>
    <input type="number" id="edad" name="edad" min="1" max="120" required>

    <br><br>
    <label for="horas">¿Cuantas horas utilizas tu celular al dia?</label>
<input type="number" id="horas" name="horas" min="0" max="24" required>

<br><br>
<label for="uso">¿Para que utilizas principalmente tu celular?</label>
<select id="uso" name="uso" required>
    <option value="">Selecciona una opcion</option>
    <option value="Entretenimiento">Entretenimiento</option>
    <option value="Estudios">Estudios</option>
    <option value="Trabajo">Trabajo</option>
    <option value="Comunicacion">Comunicacion</option>
    <option value="Otro">Otro</option>
</select>

<br><br>

<label for="aplicacion">¿Que aplicacion utilizas mas?</label>
<select id="aplicacion" name="aplicacion" required>

    <option value="">Selecciona una aplicacion</option>

    <?php
    while ($fila = mysqli_fetch_assoc($consulta_aplicaciones)) {
        echo "<option value='" . $fila['nombre'] . "'>" . $fila['nombre'] . "</option>";
    }
    ?>

<option value="Otra">Otra</option>

</select>

<label for="otra_aplicacion" id="etiquetaOtra" style="display: none;">
    Escribe el nombre de la aplicacion:
</label>

<input type="text" id="otra_aplicacion" name="otra_aplicacion"
style="display: none;">

<br><br>

    <button type="submit">Enviar encuesta</button>

</form>
</section>

</main>
<footer>
    <p>Proyecto final de Programacion - Quinto Semestre</p>
</footer>

<script>

document.getElementById("aplicacion").addEventListener("change", function() {

    let etiqueta = document.getElementById("etiquetaOtra");
    let campo = document.getElementById("otra_aplicacion");

    if (this.value == "Otra") {
        etiqueta.style.display = "block";
        campo.style.display = "block";
        campo.required = true;
    } else {
        etiqueta.style.display = "none";
        campo.style.display = "none";
        campo.required = false;
        campo.value = "";
    }

});

document.getElementById("formularioEncuesta").addEventListener("submit", function(event) {

    let edad = document.getElementById("edad").value;
    let horas = document.getElementById("horas").value;

    if (edad < 1 || edad > 120) {
        alert("La edad debe estar entre 1 y 120 años.");
        event.preventDefault();
    }

    if (horas < 0 || horas > 24) {
        alert("Las horas deben estar entre 0 y 24.");
        event.preventDefault();
    }

});
</script>

</body>
</html>