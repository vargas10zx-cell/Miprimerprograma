<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultados de Consulta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-info text-white text-center">
      <h2>Resultados de la Consulta</h2>
    </div>
    <div class="card-body">
      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda") 
          or die("Problemas con la conexión: " . mysqli_error($conexion));

      $idpersona = $_POST['idpersona'];
      $tipo = $_POST['tipo'];
      $idactividades = $_POST['idactividades'] ?? null;

      $persona = mysqli_query($conexion, "SELECT * FROM personas WHERE idpersona='$idpersona'")
          or die("Error en la consulta de persona: " . mysqli_error($conexion));

      if ($reg = mysqli_fetch_array($persona)) {
          echo "<h4 class='text-primary'>Datos de la Persona</h4>";
          echo "<ul class='list-group mb-4'>";
          echo "<li class='list-group-item'><strong>ID:</strong> {$reg['idpersona']}</li>";
          echo "<li class='list-group-item'><strong>Nombre:</strong> {$reg['nombre']}</li>";
          echo "<li class='list-group-item'><strong>Dirección:</strong> {$reg['direccion']}</li>";
          echo "<li class='list-group-item'><strong>Teléfono:</strong> {$reg['telefono']}</li>";
          echo "<li class='list-group-item'><strong>Correo:</strong> {$reg['correo']}</li>";
          echo "</ul>";

          if ($tipo == "todas") {
              $actividades = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona'")
                  or die("Problemas en la consulta de actividades: " . mysqli_error($conexion));

              if (mysqli_num_rows($actividades) > 0) {
                  echo "<h4 class='text-success'>Todas las Actividades</h4>";
                  echo "<div class='table-responsive'><table class='table table-bordered table-hover'>";
                  echo "<thead class='table-primary'><tr><th>ID</th><th>Fecha</th><th>Hora</th><th>Actividad</th><th>Observaciones</th></tr></thead><tbody>";
                  while ($act = mysqli_fetch_array($actividades)) {
                      echo "<tr>
                              <td>{$act['idactividades']}</td>
                              <td>{$act['fecha']}</td>
                              <td>{$act['hora']}</td>
                              <td>{$act['actividades']}</td>
                              <td>{$act['observaciones']}</td>
                            </tr>";
                  }
                  echo "</tbody></table></div>";
              } else {
                  echo "<div class='alert alert-warning'>No hay actividades registradas.</div>";
              }

          } elseif ($tipo == "una" && !empty($idactividades)) {
              $actividad = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona' AND idactividades='$idactividades'")
                  or die("Error en la consulta de actividad: " . mysqli_error($conexion));

              if ($act = mysqli_fetch_array($actividad)) {
                  echo "<h4 class='text-success'>Actividad Específica</h4>";
                  echo "<ul class='list-group'>";
                  echo "<li class='list-group-item'><strong>ID Actividad:</strong> {$act['idactividades']}</li>";
                  echo "<li class='list-group-item'><strong>Fecha:</strong> {$act['fecha']}</li>";
                  echo "<li class='list-group-item'><strong>Hora:</strong> {$act['hora']}</li>";
                  echo "<li class='list-group-item'><strong>Actividad:</strong> {$act['actividades']}</li>";
                  echo "<li class='list-group-item'><strong>Observaciones:</strong> {$act['observaciones']}</li>";
                  echo "</ul>";
              } else {
                  echo "<div class='alert alert-danger'>No se encontró ninguna actividad con ese ID.</div>";
              }
          } else {
              echo "<div class='alert alert-warning'>No ingresó el ID de la actividad.</div>";
          }
      } else {
          echo "<div class='alert alert-danger'>No existe una persona con el ID $idpersona.</div>";
      }

      mysqli_close($conexion);
      ?>
    </div>
    <div class="card-footer text-center">
      <a href="consulta.html" class="btn btn-outline-success">Nueva consulta</a>
      <a href="menu.php" class="btn btn-outline-primary ms-2">Regresar al menú</a>
    </div>
  </div>
</div>
</body>
</html>
