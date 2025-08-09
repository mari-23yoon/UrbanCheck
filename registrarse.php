<?php
$conectar = mysqli_connect('localhost', 'root', '', 'proyecto');

if (!$conectar) {
    echo "<script>
        alert('No se pudo conectar a la base de datos.');
        window.location.href = 'registrarse.html';
    </script>";
    exit;
}

$nombre = mysqli_real_escape_string($conectar, $_POST['nombre']);
$correo = mysqli_real_escape_string($conectar, $_POST['correo']);
$contrasena1 = $_POST['contrasena1'];
$contrasena2 = $_POST['contrasena2'];

if ($contrasena1 !== $contrasena2) {
    echo "<script>
        alert('Las contraseñas no coinciden. Intenta de nuevo.');
        window.location.href = 'registrarse.html';
    </script>";
    exit;
}
$contrasena_plana = $contrasena1;

$stmt = $conectar->prepare("INSERT INTO registro (nombre, correo, contrasena) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $contrasena_plana);

if ($stmt->execute()) {
    echo "<script>
        alert('Usuario registrado correctamente.');
        window.location.href = 'inicio.html';
    </script>";
} else {
    echo "<script>
        alert('Hubo un error al guardar los datos.');
        window.location.href = 'registrarse.html';
    </script>";
}

$stmt->close();
$conectar->close();
?>

