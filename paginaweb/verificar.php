<?php
session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
  $fila = $resultado->fetch_assoc();
  if (password_verify($contrasena, $fila['contrasena'])) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['nombre'] = $fila['nombre'];
    header("Location: bienvenido.php");
    exit();
  } else {
    echo "Contraseña incorrecta.";
  }
} else {
  echo "Usuario no encontrado.";
}
$conexion->close();
?>
