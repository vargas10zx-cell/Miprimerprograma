<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Actividad</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #f0fff4, #ffffff);">
<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-body">
      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda")
          or die("<div class='alert alert-danger text-center'>Problemas con la conexión</div>");

      $idpersona = $_POST['idpersona'];
      $consulta = mysqli_query($conexion, "SELECT * FROM personas WHERE idpersona = '$idpersona'")
          or die("<div class='alert alert-danger text-center'>Problemas en la consulta</div>");

      if ($persona = mysqli_fetch_array($consulta)) {
          echo "<h3 class='text-center text-success mb-4'>👤 Persona encontrada: <strong>{$persona['nombre']}</strong></h3>";
          echo "<form action='insert22.php' method='post' class='w-75 mx-auto'>";
          echo "<input type='hidden' name='idpersona' value='{$persona['idpersona']}'>";

          echo "<div class='mb-3'>
                  <label class='form-label'>Fecha:</label>
                  <input type='date' name='fecha' class='form-control' required>
                </div>";
          echo "<div class='mb-3'>
                  <label class='form-label'>Hora:</label>
                  <input type='time' name='hora' class='form-control' required>
                </div>";
          echo "<div class='mb-3'>
                  <label class='form-label'>Actividad:</label>
                  <input type='text' name='actividades' class='form-control' required>
                </div>";
          echo "<div class='mb-3'>
                  <label class='form-label'>Observaciones:</label>
                  <input type='text' name='observaciones' class='form-control'>
                </div>";

          echo "<div class='text-center'>
                  <button type='submit' class='btn btn-success'>Registrar Actividad</button>
                </div>";
          echo "</form>";
      } else {
          echo "<div class='alert alert-warning text-center mt-3'>
                  ⚠️ No existe una persona con el ID <strong>$idpersona</strong>
                </div>";
      }

      mysqli_close($conexion);
      ?>

      <div class="text-center mt-4">
        <a href="insert2.html" class="btn btn-secondary">↩️ Buscar otra persona</a>
        <a href="menu.php" class="btn btn-primary">🏠 Volver al menú</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
