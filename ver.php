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
    <title>Consulta</title>
     <link rel="icon" type="image/png" href="img/Imagen de WhatsApp 2025-07-19 a las 12.28.46_7f9e5a9f.jpg">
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
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(3px);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ccc;
        }

        table th {
            background-color: #4faac2;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f5f5f5;
        }

        img {
            max-width: 200px;
            height: auto;
            border-radius: 10px;
        }

        .back-button {
            display: block;
            width: fit-content;
            margin: 30px auto 0;
            padding: 10px 20px;
            background-color: #5da6c4;
            color: white;
            text-decoration: none;
            border-radius: 8px;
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
        <h2>Reportes registrados</h2>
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
                    echo "<td><img src='data:image/jpeg;base64,$imagen' alt='Foto del reporte'></td>";

                    echo "<td>" . $fila["correo"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No hay reportes registrados</td></tr>";
            }

            $conexion->close();
            ?>
        </table>

        <a href="principal.html" class="back-button">← Regresar</a>
    </div>
</body>
</html>
