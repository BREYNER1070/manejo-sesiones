<?php
try {
    $con = new PDO("mysql:host=localhost;dbname=pruebas", "root", "");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $con->exec("SET NAMES utf8");
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
// echo "Conexión exitosa";
?>