<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Toda la Agenda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-danger text-white text-center">
      <h3>Eliminar Toda la Agenda</h3>
    </div>
    <div class="card-body text-center">

      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
          // Ejecutar eliminación
          $conexion = mysqli_connect("localhost", "root", "", "agenda")
              or die("<div class='alert alert-danger'>Problemas con la conexión: " . mysqli_error($conexion) . "</div>");

          if (mysqli_query($conexion, "DELETE FROM actividades") &&
              mysqli_query($conexion, "DELETE FROM personas")) {
              echo "<div class='alert alert-success'>✅ Toda la agenda (personas y actividades) ha sido eliminada correctamente.</div>";
          } else {
              echo "<div class='alert alert-danger'>❌ Ocurrió un problema al eliminar: " . mysqli_error($conexion) . "</div>";
          }

          mysqli_close($conexion);

          echo "<a href='menu.php' class='btn btn-primary mt-3'>⬅️ Regresar al menú</a>";

      } else {
          // Mostrar confirmación
          ?>
          <p class="lead">⚠️ ¿Estás seguro que deseas eliminar <b>todas las personas y actividades</b> de la agenda?</p>
          <form method="post">
            <input type="hidden" name="confirmar" value="sí">
            <button type="submit" class="btn btn-danger">✅ Sí, eliminar todo</button>
            <a href="menu.php" class="btn btn-secondary">❌ No, regresar al menú</a>
          </form>
          <?php
      }
      ?>

    </div>
  </div>
</div>

</body>
</html>
