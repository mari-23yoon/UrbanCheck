
<?php
if (isset($_GET['folio'])) {
    $folio = $_GET['folio'];

    
    $conexion = new mysqli("localhost", "root", "", "proyecto");

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $sql = "DELETE FROM reporte WHERE folio = '$folio'";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert('Reporte eliminado correctamente'); window.location.href='consulta.php';</script>";
    } else {
        //echo "Error al eliminar el reporte: " . $conexion->error;//
        echo "<script>alert('Error al eliminar el reporte'); window.location.href='consulta.php';</script>";
    }

    $conexion->close();
} else {
    echo "Folio no especificado.";
}
?>
