<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actividad Eliminada</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-dark text-white text-center">
      <h3>Resultado de Eliminación</h3>
    </div>
    <div class="card-body text-center">

      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda")
        or die("<div class='alert alert-danger'>Problemas con la conexión.</div>");

      $idpersona = $_POST['idpersona'];
      $tipo = $_POST['tipo'];
      $idactividades = $_POST['idactividades'] ?? null;

      if ($tipo == "todas") {
          mysqli_query($conexion, "DELETE FROM actividades WHERE idpersona='$idpersona'")
            or die("<div class='alert alert-danger'>Error al eliminar actividades: " . mysqli_error($conexion) . "</div>");
          echo "<div class='alert alert-success'>✅ Todas las actividades de la persona con ID $idpersona fueron eliminadas correctamente.</div>";

      } elseif ($tipo == "una" && !empty($idactividades)) {
          mysqli_query($conexion, "DELETE FROM actividades WHERE idactividades='$idactividades' AND idpersona='$idpersona'")
            or die("<div class='alert alert-danger'>Error al eliminar la actividad: " . mysqli_error($conexion) . "</div>");
          echo "<div class='alert alert-success'>✅ Actividad con ID $idactividades eliminada correctamente.</div>";

      } else {
          echo "<div class='alert alert-warning'>No se especificó correctamente la actividad a eliminar.</div>";
      }

      mysqli_close($conexion);
      ?>

      <div class="mt-4">
        <a href="eliminar4.html" class="btn btn-outline-success">Eliminar otra</a>
        <a href="menu.php" class="btn btn-primary ms-2">Volver al menú</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
