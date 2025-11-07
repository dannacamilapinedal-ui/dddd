<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header("Location: login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Harry Potter y la piedra filosofal</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .book-info {
      max-width: 700px;
      margin: 40px auto;
      background-color: #fff8ec;
      border: 2px solid #f5d7b2;
      border-radius: 10px;
      padding: 30px;
      text-align: center;
    }

    .book-info img {
      width: 250px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .book-info h2 {
      color: #5a2e1d;
      margin-bottom: 10px;
    }

    .book-info p {
      font-size: 16px;
      color: #5a2e1d;
    }

    .back-button {
      margin-top: 30px;
    }

    .back-button a {
      background-color: #8b4c39;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
    }

    .back-button a:hover {
      background-color: #6e3a2c;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo-box">
      <img src="logo.png" alt="Thinker World Logo" class="logo">
    </div>

    <div class="book-info">
      <img src="harrypotter.png" alt="Harry Potter">
      <h2>Harry Potter y la piedra filosofal</h2>
      <p><strong>Autor:</strong> J.K. Rowling</p>
      <p><strong>Sinopsis:</strong> Harry descubre que es un mago y comienza su aventura en Hogwarts, enfrentando misterios, magia y amistad en su primer año escolar.</p>

      <div class="back-button">
        <a href="bienvenido.php">← Volver</a>
      </div>
    </div>
  </div>
</body>
</html>
