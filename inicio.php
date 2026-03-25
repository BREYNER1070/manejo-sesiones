<?php
require_once "conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <link rel="stylesheet" href="styles.css">
</head>
<?php
$errores = [];
$exito   = false;
$nombre    = "";
$correo    = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $nombre    = trim($_POST["nombre"] ?? "");
    $correo    = trim($_POST["correo"] ?? "");
    $password  = $_POST["password"] ?? "";
    $confirmar = $_POST["confirmar_password"] ?? "";
 
    
    $regex_nombre = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]{3,}$/u';
 

    $regex_password = '/^(?=.*[A-Za-z])(?=.*\d).{6,}$/';
 
    // Validar nombre
    if (empty($nombre)) {
        $errores["nombre"] = "El nombre es obligatorio.";
    } elseif (!preg_match($regex_nombre, $nombre)) {
        $errores["nombre"] = "Solo letras y espacios, mínimo 3 caracteres.";
       $nombre = "";
    }
 
    // Validar correo
    if (empty($correo)) {
        $errores["correo"] = "El correo es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores["correo"] = "El correo no tiene un formato válido.";
        $correo = "";
    }
 
    // Validar contraseña
    if (empty($password)) {
        $errores["password"] = "La contraseña es obligatoria.";
    } elseif (!preg_match($regex_password, $password)) {
        $errores["password"] = "Mínimo 6 caracteres, con al menos una letra y un número.";
    }
 
    // Confirmar contraseña
    if (empty($confirmar)) {
        $errores["confirmar_password"] = "Debes confirmar tu contraseña.";
    } elseif ($password !== $confirmar) {
        $errores["confirmar_password"] = "Las contraseñas no coinciden.";
    }
 
    if (empty($errores)) {
        $password_segura = password_hash($password, PASSWORD_DEFAULT);
    
        try {
        $sql = "INSERT INTO usuario (nombre, email, password) VALUES (:nombre, :correo, :password)";
        $stmt = $con->prepare($sql);
        $stmt->execute([
            ":nombre"   => $nombre,
            ":correo"   => $correo,
            ":password" => $password_segura
        ]);
        session_start();
        $_SESSION["usuario"] = $nombre;
        $_SESSION["correo"] = $correo;  
        header("Location: inicio.php");
        exit();
        $exito = true;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $errores["correo"] = "Este correo ya está registrado.";
        } else {
            $errores["db"] = "Error al registrar: " . $e->getMessage();
        }
    }
    }

}
?>
<body >
 
  <form action="" method="POST" class="form-container">
 
    <h2>Registro</h2>
 
    <?php if ($exito): ?>
      <p class="validos">Datos válidos ✅</p>
    <?php endif; ?>
 
    <div class="mb-4">
      <input type="text" name="nombre" class="input" placeholder="Nombre"
      value="<?= htmlspecialchars($nombre) ?>" required>
      <?php if (isset($errores["nombre"])): ?>
        <p class="error-msg"><?= $errores["nombre"] ?></p>
      <?php endif; ?>
    </div>
 
    <div class="mb-4">
      <!-- <label class="label">Correo</label> -->
      <input type="email" name="correo" class="input" placeholder="Correo electrónico" value="<?= htmlspecialchars($correo) ?>" required>
      <?php if (isset($errores["correo"])): ?>
        <p class="error-msg"><?= $errores["correo"] ?></p>
      <?php endif; ?>
    </div>
 
    <div class="mb-4">
      <!-- <label class="label">Contraseña</label> -->
      <input type="password" name="password" class="input" placeholder="Contraseña" required>
      <?php if (isset($errores["password"])): ?>
        <p class="error-msg"><?= $errores["password"] ?></p>
      <?php endif; ?>
    </div>
 
    <div class="mb-6">
      <!-- <label class="label">Confirmar contraseña</label> -->
      <input type="password" name="confirmar_password" class="input" placeholder="Confirmar contraseña" required>
      <?php if (isset($errores["confirmar_password"])): ?>
        <p class="error-msg"><?= $errores["confirmar_password"] ?></p>
      <?php endif; ?>
    </div>
 
    <button type="submit" class="btn">Registrarse</button>
 
  </form>
 
</body>
</html>