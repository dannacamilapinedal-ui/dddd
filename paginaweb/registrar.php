<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$gmail = $_POST['gmail'];
$numero = $_POST['numero'];
$usuario = $_POST['usuario'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, gmail, numero, usuario, contrasena)
        VALUES ('$nombre', '$gmail', '$numero', '$usuario', '$contrasena')";

if ($conexion->query($sql) === TRUE) {
  echo "Registro exitoso.";
} else {
  echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>
