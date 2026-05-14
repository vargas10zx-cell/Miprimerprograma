<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actividad Registrada</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #fffde7, #ffffff);">
<div class="container py-5">
  <div class="card shadow-lg text-center p-4">
    <?php
    $conexion = mysqli_connect("localhost", "root", "", "agenda")
        or die("<div class='alert alert-danger'>Problemas con la conexión</div>");

    mysqli_query($conexion, "INSERT INTO actividades (idpersona, fecha, hora, actividades, observaciones)
        VALUES ('$_POST[idpersona]', '$_POST[fecha]', '$_POST[hora]', '$_POST[actividades]', '$_POST[observaciones]')")
        or die("<div class='alert alert-danger'>Problemas al insertar actividad</div>");

    mysqli_close($conexion);
    ?>

    <h3 class="text-success mb-3">✅ Actividad registrada correctamente</h3>
    <p>La información fue guardada en la base de datos con éxito.</p>

    <div class="mt-4">
      <a href="insert2.html" class="btn btn-secondary">➕ Registrar otra actividad</a>
      <a href="menu.php" class="btn btn-primary">🏠 Volver al menú</a>
    </div>
  </div>
</div>
</body>
</html>
