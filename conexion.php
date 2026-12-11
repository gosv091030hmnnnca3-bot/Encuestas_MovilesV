<?php

$conexion = mysqli_connect("localhost", "root", "", "encuestas_moviles");

if (!$conexion) {
    die("Error al conectar con la base de datos");
}

?>