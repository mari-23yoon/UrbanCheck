<?php
$conexion = new mysqli("localhost", "root", "", "proyecto");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['folio'])) {
    $folio = $_GET['folio'];
    $sql = "SELECT * FROM reporte WHERE folio='$folio'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
    } else {
        echo "Reporte no encontrado.";
        exit();
    }
} elseif (isset($_POST['folio'])) {
    $folio = $_POST['folio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $ubicacion = $_POST['ubicacion'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $correo = $_POST['correo'];

    $sql = "UPDATE reporte SET 
                fecha='$fecha',
                hora='$hora',
                ubicacion='$ubicacion',
                tipo='$tipo',
                descripcion='$descripcion',
                correo='$correo'
            WHERE folio='$folio'";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert('Reporte actualizado correctamente'); window.location.href='consulta.php';</script>";
    } else {
        echo "Error al actualizar el reporte: " . $conexion->error;
    }

    $conexion->close();
    exit();
} else {
    echo "Folio no especificado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Reporte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-image: url('img/fondo.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background-color: rgba(255, 255, 255, 0.97);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2b5d78;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            margin-top: 15px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .btn-container {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        input[type="submit"],
        a.cancel-btn {
            background-color: #428aa3;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.2s ease;
        }

        input[type="submit"]:hover,
        a.cancel-btn:hover {
            background-color: #2c6a82;
        }

        @media (max-width: 500px) {
            .btn-container {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Actualizar Reporte</h2>

        <form method="post" action="actualizar.php">
            <input type="hidden" name="folio" value="<?php echo $fila['folio']; ?>">

            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?php echo $fila['fecha']; ?>" required>

            <label>Hora:</label>
            <input type="time" name="hora" value="<?php echo $fila['hora']; ?>" required>

            <label>Ubicación:</label>
            <input type="text" name="ubicacion" value="<?php echo $fila['ubicacion']; ?>" required>

            <label>Tipo:</label>
            <input type="text" name="tipo" value="<?php echo $fila['tipo']; ?>" required>

            <label>Descripción:</label>
            <textarea name="descripcion" rows="4" required><?php echo $fila['descripcion']; ?></textarea>

            <label>Correo:</label>
            <input type="email" name="correo" value="<?php echo $fila['correo']; ?>" required>

            <div class="btn-container">
                <input type="submit" value="Guardar Cambios">
                <a href="consulta.php" class="cancel-btn">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
