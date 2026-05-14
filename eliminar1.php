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
        <h3>Confirmar Eliminación de Persona</h3>
      </div>
      <div class="card-body">

        <?php
        $conexion = mysqli_connect("localhost", "root", "", "agenda")
          or die("<div class='alert alert-danger'>Problemas con la conexión.</div>");

        $idpersona = $_POST['idpersona'];
        $consulta = mysqli_query($conexion, "SELECT * FROM personas WHERE idpersona='$idpersona'")
          or die("<div class='alert alert-danger'>Error en la consulta: " . mysqli_error($conexion) . "</div>");

        if ($persona = mysqli_fetch_array($consulta)) {
          echo "<div class='alert alert-warning text-center'>
                  <strong>⚠️ Atención:</strong> Esta acción eliminará a la persona y todas sus actividades relacionadas.
                </div>";

          echo "<h5 class='mt-4'><b>Datos de la Persona:</b></h5>";
          echo "<ul class='list-group mb-4'>
                  <li class='list-group-item'><b>Nombre:</b> {$persona['nombre']}</li>
                  <li class='list-group-item'><b>Dirección:</b> {$persona['direccion']}</li>
                  <li class='list-group-item'><b>Teléfono:</b> {$persona['telefono']}</li>
                  <li class='list-group-item'><b>Correo:</b> {$persona['correo']}</li>
                </ul>";

          $actividades = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona'")
            or die("<div class='alert alert-danger'>Error al consultar actividades: " . mysqli_error($conexion) . "</div>");

          if (mysqli_num_rows($actividades) > 0) {
            echo "<h5><b>Actividades Registradas:</b></h5><ul class='list-group'>";
            while ($act = mysqli_fetch_array($actividades)) {
              echo "<li class='list-group-item'>
                      <b>Fecha:</b> {$act['fecha']} |
                      <b>Hora:</b> {$act['hora']} |
                      <b>Actividad:</b> {$act['actividades']} |
                      <b>Observaciones:</b> {$act['observaciones']}
                    </li>";
            }
            echo "</ul>";
          } else {
            echo "<div class='alert alert-info mt-3'>No hay actividades registradas para esta persona.</div>";
          }

          echo "
          <form action='eliminaruno.php' method='post' class='text-center mt-4'>
            <input type='hidden' name='idpersona' value='$idpersona'>
            <button type='submit' class='btn btn-danger px-4'>🗑️ Eliminar Definitivamente</button>
            <a href='eliminar_persona.html' class='btn btn-secondary ms-2'>Cancelar</a>
          </form>";
        } else {
          echo "<div class='alert alert-warning text-center'>No existe ninguna persona con el ID <b>$idpersona</b>.</div>";
        }

        mysqli_close($conexion);
        ?>
        <div class="text-center mt-3">
          <a href="menu.php" class="btn btn-primary">Regresar al menú</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
