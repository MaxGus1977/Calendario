<?php
$usuario  = "practicas_user";
$password = "practicas_pass";
$servidor = "localhost";
$basededatos = "practicas";

try {
    $con = new PDO("mysql:host=$servidor;dbname=$basededatos;charset=utf8", $usuario, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

