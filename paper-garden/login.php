<?php
session_start();
require 'conexion.php';

$correo = $_POST['correo'];
$clave = $_POST['clave'];

$stmt = $conn->prepare("SELECT id, nombre, clave FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($clave, $user['clave'])) {
        $_SESSION['usuario'] = $user['nombre'];
        header("Location: usuario.php");
        exit;
    }
}
header("Location: usuario.php?error=Credenciales inválidas");
?>
