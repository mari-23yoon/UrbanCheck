<?php
$conexion = new mysqli("localhost", "root", "", "proyecto");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $fotoContenido = file_get_contents($_FILES['foto']['tmp_name']);
} else {
    die("Error al subir la imagen.");
}

$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$ubicacion = $_POST['ubicacion'];
$tipo = $_POST['tipo'];
$descripcion = $_POST['descripcion'];
$correo = $_POST['correo'];

$sql = "INSERT INTO reporte (fecha, hora, ubicacion, tipo, descripcion, foto, correo) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$mts = $conexion->prepare($sql);
$mts->bind_param("sssssss", $fecha, $hora, $ubicacion, $tipo, $descripcion, $fotoContenido, $correo);

if ($mts->execute()) {
    $folio = $conexion->insert_id;
    $folio_formateado = "FOL-" . str_pad($folio, 4, "0", STR_PAD_LEFT);
  //  echo "Reporte registrado con folio: " . $folio_formateado;
    //    echo "<script>
      //      setTimeout(function(){
        //        window.location.href = 'ver.php';
          //  }, 3500);
          //</script>";
//} else {
  //  echo "Error al insertar: " . $mts->error;
    //  echo "<script>
      //      setTimeout(function(){
        //        window.location.href = 'reporte.html';
          //  }, 3500);
         // </script>";


            echo "<script>
        alert('Reporte registrado con folio: " . $folio_formateado . "');
        setTimeout(function(){
            window.location.href = 'ver.php';
        }, 500);
    </script>";
} else {
    echo "<script>
        alert('Error al insertar: " . $mts->error . "');
        setTimeout(function(){
            window.location.href = 'reporte.html';
        }, 500);
    </script>";

}

$mts->close();
$conexion->close();
?>
