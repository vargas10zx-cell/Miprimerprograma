<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Persona</title>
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

        if(isset($_POST['idpersona'])){
          $idpersona = $_POST['idpersona'];

          // Eliminar actividades primero
          $sql_actividades = "DELETE FROM actividades WHERE idpersona='$idpersona'";
          if(mysqli_query($conexion, $sql_actividades)){
            // Luego eliminar la persona
            $sql_persona = "DELETE FROM personas WHERE idpersona='$idpersona'";
            if(mysqli_query($conexion, $sql_persona)){
              echo "<div class='alert alert-success'>✅ Persona y sus actividades eliminadas correctamente.</div>";
            } else {
              echo "<div class='alert alert-danger'>Error al eliminar la persona: " . mysqli_error($conexion) . "</div>";
            }
          } else {
            echo "<div class='alert alert-danger'>Error al eliminar actividades: " . mysqli_error($conexion) . "</div>";
          }
        } else {
          echo "<div class='alert alert-warning'>No se recibió el ID de persona.</div>";
        }

        mysqli_close($conexion);
        ?>

        <div class="mt-4">
          <a href="eliminar_persona.html" class="btn btn-outline-danger">Eliminar otra persona</a>
          <a href="menu.php" class="btn btn-primary ms-2">Volver al menú</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
