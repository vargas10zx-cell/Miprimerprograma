<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modificar Actividades</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-lg">
      <div class="card-header bg-info text-white text-center">
        <h3>Resultados de Búsqueda</h3>
      </div>
      <div class="card-body">

        <?php
        $conexion = mysqli_connect("localhost", "root", "", "agenda") 
            or die("<div class='alert alert-danger'>Problemas con la conexión.</div>");

        $idpersona = $_POST['idpersona'];
        $tipo = $_POST['tipo'];
        $idactividades = $_POST['idactividades'] ?? '';

        if ($tipo == "una" && !empty($idactividades)) {
            $consulta = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona' AND idactividades='$idactividades'");
        } else {
            $consulta = mysqli_query($conexion, "SELECT * FROM actividades WHERE idpersona='$idpersona'");
        }

        if (mysqli_num_rows($consulta) > 0) {
            while ($reg = mysqli_fetch_array($consulta)) {
                echo "
                <form action='actualizar_actividad.php' method='post' class='border p-3 rounded mb-4'>
                  <input type='hidden' name='idactividades' value='{$reg['idactividades']}'>
                  <div class='row'>
                    <div class='col-md-6'>
                      <label class='form-label'>Fecha:</label>
                      <input type='date' name='fecha' value='{$reg['fecha']}' class='form-control' required>
                    </div>
                    <div class='col-md-6'>
                      <label class='form-label'>Hora:</label>
                      <input type='time' name='hora' value='{$reg['hora']}' class='form-control' required>
                    </div>
                  </div>
                  <div class='mt-3'>
                    <label class='form-label'>Actividad:</label>
                    <input type='text' name='actividades' value='{$reg['actividades']}' class='form-control' required>
                  </div>
                  <div class='mt-3'>
                    <label class='form-label'>Observaciones:</label>
                    <textarea name='observaciones' class='form-control'>{$reg['observaciones']}</textarea>
                  </div>
                  <div class='text-center mt-4'>
                    <button type='submit' class='btn btn-warning'>Actualizar</button>
                  </div>
                </form>";
            }
        } else {
            echo "<div class='alert alert-warning'>No se encontraron actividades para esta persona.</div>";
        }

        mysqli_close($conexion);
        ?>
        <div class="text-center">
          <a href="modificar2.html" class="btn btn-secondary">Volver</a>
          <a href="menu.php" class="btn btn-primary ms-2">Menú principal</a>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
