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
  <title>Thinker World - Lectura</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .book-section {
      background-color: #fff8ec;
      border: 2px solid #f5d7b2;
      border-radius: 10px;
      max-width: 900px;
      margin: 30px auto;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .book-section h2 {
      margin-bottom: 20px;
      font-size: 24px;
      color: #5a2e1d;
    }

    .book-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .book-grid img {
      width: 100%;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }

    .test-button {
      margin-top: 30px;
      text-align: center;
    }

    .test-button button {
      background-color: #8b4c39;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }

    .test-button button:hover {
      background-color: #6e3a2c;
    }

    .contact-info {
      margin-top: 40px;
      font-size: 14px;
      color: #5a2e1d;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo-box">
      <img src="logo.png" alt="Thinker World Logo" class="logo">
    </div>

    <div class="book-section">
      <h2>Descubre el mundo de la lectura</h2>
      <div class="book-grid">
         <a href="libro1.php"><img src="harrypotter.png" alt="Harry Potter"></a>
        <img src="elprincipito.png" alt="El Principito">
        <img src="mismaestrella.png" alt="Bajo la misma estrella">
        <img src="metamorfosis.jpg" alt="La Metamorfosis">

      </div>

      <div class="test-button">
        <p>¡Descubre qué libros te pueden interesar!</p>
        <button>¡Click abajo para test!</button>
      </div>
    </div>

    <div class="contact-info">
      <p>Número de contacto: 3154725589</p>
      <p>Correo electrónico: Thinkerworld@gmail.com</p>
      <p>Instagram: Thinkerworld | Tiktok: Thinkerworld</p>
      <a href="cerrar.php"><button>Cerrar sesión</button></a>
    </div>
  </div>
</body>
</html>
