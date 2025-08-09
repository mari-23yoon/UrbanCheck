<?php
$conexion = new mysqli("localhost", "root", "", "proyecto");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$sql = "SELECT folio, fecha, hora, ubicacion, tipo, descripcion, foto, correo FROM reporte";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Registrados</title>
     <link rel="icon" type="image/png" href="img/Imagen de WhatsApp 2025-07-19 a las 12.28.46_7f9e5a9f.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-image: url('img/fondo.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #333;
        }

        .container {
            max-width: 95%;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.97);
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2b5d78;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 8px;
            text-align: center;
        }

        th {
            background-color: #4faac2;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        img {
            max-width: 150px;
            height: auto;
            border-radius: 8px;
        }

        a.action-btn {
            display: inline-block;
            background-color: #428aa3;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        a.action-btn:hover {
            background-color: #2c6a82;
        }

        .back-button {
            display: block;
            width: fit-content;
            margin: 0 auto;
            padding: 12px 24px;
            background-color: #5da6c4;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #428aa3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reportes Registrados</h2>
        <table>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Ubicación</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Foto</th>
                <th>Correo</th>
                <th>Eliminar</th>
                <th>Actualizar</th>
            </tr>

            <?php
            if ($resultado->num_rows > 0) {
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila["folio"] . "</td>";
                    echo "<td>" . $fila["fecha"] . "</td>";
                    echo "<td>" . $fila["hora"] . "</td>";
                    echo "<td>" . $fila["ubicacion"] . "</td>";
                    echo "<td>" . $fila["tipo"] . "</td>";
                    echo "<td>" . $fila["descripcion"] . "</td>";

                    $imagen = base64_encode($fila["foto"]);
                    echo "<td><img src='data:image/jpeg;base64,$imagen'></td>";

                    echo "<td>" . $fila["correo"] . "</td>";

                    echo "<td><a class='action-btn' href='eliminar.php?folio=" . $fila['folio'] . "' onclick=\"return confirm('¿Estás seguro de eliminar este reporte?');\">Eliminar</a></td>";
                    echo "<td><a class='action-btn' href='actualizar.php?folio=" . $fila['folio'] . "'>Actualizar</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='10'>No hay reportes registrados</td></tr>";
            }

            $conexion->close();
            ?>
        </table>
        <a href="inicio.html" class="back-button">← Regresar</a>
    </div>
</body>
</html>
