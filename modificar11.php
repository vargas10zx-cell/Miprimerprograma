<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Persona</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-success text-white text-center">
      <h2>Actualización de Persona</h2>
    </div>
    <div class="card-body text-center">
      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda") 
          or die("Problemas con la conexión");

      $idpersona = $_POST['idpersona'];
      $nombre = $_POST['nombre'];
      $direccion = $_POST['direccion'];
      $telefono = $_POST['telefono'];
      $correo = $_POST['correo'];

      mysqli_query($conexion, "UPDATE personas 
                              SET nombre='$nombre', direccion='$direccion', telefono='$telefono', correo='$correo' 
                              WHERE idpersona='$idpersona'")
          or die("<div class='alert alert-danger'>Problemas al actualizar persona: " . mysqli_error($conexion) . "</div>");

      echo "<div class='alert alert-success'>✅ Datos de la persona actualizados correctamente.</div>";

      mysqli_close($conexion);
      ?>
      <a href="menu.php" class="btn btn-primary mt-3">Regresar al menú</a>
    </div>
  </div>
</div>
</body>
</html>
