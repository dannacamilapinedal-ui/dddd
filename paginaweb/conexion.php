<?php
$conexion = new mysqli("localhost", "root", "", "paginaweb");

if ($conexion->connect_error) {
  die("Conexión fallida: " . $conexion->connect_error);
}
?>
