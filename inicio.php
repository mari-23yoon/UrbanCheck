<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "proyecto");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$correo = $_POST['Correo'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if ($correo && $contrasena) {
    // Consulta preparada para evitar inyección SQL
    $stmt = $conexion->prepare("SELECT * FROM registro WHERE correo = ? AND contrasena = ?");
    $stmt->bind_param("ss", $correo, $contrasena);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $_SESSION['correo'] = $correo;
        header("Location: consulta.php");
        exit();
    } else {
        // Redirigir con parámetro error=1 para mostrar alerta en HTML
        header("Location: inicio.html?error=1");
        exit();
    }
} else {
    // Si falta correo o contraseña, también redirigir con error
    header("Location: inicio.html?error=1");
    exit();
}
?>
