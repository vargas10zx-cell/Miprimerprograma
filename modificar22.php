<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Actividad</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-lg">
      <div class="card-header bg-success text-white text-center">
        <h2>Resultado de la Actualización</h2>
      </div>
      <div class="card-body text-center">
        <?php
        $conexion = mysqli_connect("localhost", "root", "", "agenda") 
            or die("<div class='alert alert-danger'>Problemas con la conexión.</div>");

        $idactividades = $_POST['idactividades'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];
        $actividades = $_POST['actividades'];
        $observaciones = $_POST['observaciones'];

        mysqli_query($conexion, "UPDATE actividades 
                                SET fecha='$fecha', hora='$hora', actividades='$actividades', observaciones='$observaciones' 
                                WHERE idactividades='$idactividades'")
            or die("<div class='alert alert-danger'>Error al actualizar: " . mysqli_error($conexion) . "</div>");

        echo "<div class='alert alert-success'>✅ Actividad actualizada correctamente.</div>";

        mysqli_close($conexion);
        ?>
        <a href="modificar2.html" class="btn btn-outline-success mt-3">Modificar otra</a>
        <a href="menu.php" class="btn btn-primary mt-3 ms-2">Volver al menú</a>
      </div>
    </div>
  </div>

</body>
</html>
