<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bienvenida</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class ="hola">
        <h1>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?> </h1>
        <button id="cerrar-sesion" onclick="location.href='logout.php'">Cerrar sesión</button>
    </div>
</body>
</html> 