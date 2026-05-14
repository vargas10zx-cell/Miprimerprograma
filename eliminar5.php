<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Confirmar Eliminación</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-danger text-white text-center">
      <h3>Confirmar Eliminación de Actividad</h3>
    </div>
    <div class="card-body">

      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda")
        or die("<div class='alert alert-danger'>Problemas con la conexión.</div>");

      $idpersona = $_POST['idpersona'];
      $tipo = $_POST['tipo'];
      $idactividades = $_POST['idactividades'] ?? null;

      $consulta = mysqli_query($conexion, "SELECT * FROM personas WHERE idpersona='$idpersona'")
        or die("<div class='alert alert-danger'>Error en la consulta: " . mysqli_error($conexion) . "</div>");

      if ($persona = mysqli_fetch_array($consulta)) {
          echo "<h5><b>Persona:</b> {$persona['nombre']} ({$persona['idpersona']})</h5>";

          if ($tipo == "todas") {
              $actividades = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona'")
                or die("<div class='alert alert-danger'>Error al consultar actividades: " . mysqli_error($conexion) . "</div>");

              if (mysqli_num_rows($actividades) > 0) {
                  echo "<ul class='list-group mb-3'>";
                  while ($act = mysqli_fetch_array($actividades)) {
                      echo "<li class='list-group-item'>
                              <b>ID:</b> {$act['idactividades']} |
                              <b>Actividad:</b> {$act['actividades']} |
                              <b>Fecha:</b> {$act['fecha']} |
                              <b>Hora:</b> {$act['hora']}
                            </li>";
                  }
                  echo "</ul>";

                  echo "<form action='eliminar6.php' method='post' class='text-center'>
                          <input type='hidden' name='idpersona' value='$idpersona'>
                          <input type='hidden' name='tipo' value='todas'>
                          <button type='submit' class='btn btn-danger px-4'>Eliminar TODAS las actividades</button>
                        </form>";
              } else {
                  echo "<div class='alert alert-info'>No hay actividades registradas para esta persona.</div>";
              }

          } elseif ($tipo == "una" && !empty($idactividades)) {
              $act = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona' AND idactividades='$idactividades'")
                or die("<div class='alert alert-danger'>Error al consultar la actividad: " . mysqli_error($conexion) . "</div>");

              if ($fila = mysqli_fetch_array($act)) {
                  echo "<h5>Actividad a eliminar:</h5>";
                  echo "<ul class='list-group mb-3'>
                          <li class='list-group-item'><b>ID:</b> {$fila['idactividades']}</li>
                          <li class='list-group-item'><b>Fecha:</b> {$fila['fecha']}</li>
                          <li class='list-group-item'><b>Hora:</b> {$fila['hora']}</li>
                          <li class='list-group-item'><b>Actividad:</b> {$fila['actividades']}</li>
                          <li class='list-group-item'><b>Observaciones:</b> {$fila['observaciones']}</li>
                        </ul>";

                  echo "<form action='eliminar6.php' method='post' class='text-center'>
                          <input type='hidden' name='idpersona' value='$idpersona'>
                          <input type='hidden' name='tipo' value='una'>
                          <input type='hidden' name='idactividades' value='$idactividades'>
                          <button type='submit' class='btn btn-danger px-4'>Eliminar esta actividad</button>
                        </form>";
              } else {
                  echo "<div class='alert alert-warning'>No se encontró una actividad con ese ID.</div>";
              }
          } else {
              echo "<div class='alert alert-warning'>No se especificó correctamente la actividad.</div>";
          }

      } else {
          echo "<div class='alert alert-warning'>No existe la persona con ID $idpersona.</div>";
      }

      mysqli_close($conexion);
      ?>

      <div class="mt-4 text-center">
        <a href="eliminar4.html" class="btn btn-outline-success">Nueva búsqueda</a>
        <a href="menu.php" class="btn btn-primary ms-2">Volver al menú</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
