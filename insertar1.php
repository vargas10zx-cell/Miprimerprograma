<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultado de Registro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg, #d7e1ec, #ffffff);">

<div class="container py-5">
  <div class="card shadow-lg mx-auto text-center" style="max-width: 500px;">
    <div class="card-body">
      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda") or die("<div class='alert alert-danger'>Problemas con la conexión</div>");

      $nombre = $_POST['nombre'];
      $direccion = $_POST['direccion'];
      $telefono = $_POST['telefono'];
      $correo = $_POST['correo'];

      mysqli_query($conexion, "INSERT INTO personas (nombre, direccion, telefono, correo) VALUES 
        ('$nombre', '$direccion', '$telefono', '$correo')")
        or die("<div class='alert alert-danger'>Problemas al insertar persona: " . mysqli_error($conexion) . "</div>");

      mysqli_close($conexion);

      echo "<h3 class='text-success'>✅ La persona fue dada de alta correctamente</h3>";
      ?>

      <div class="mt-4">
        <a href="menu.php" class="btn btn-primary">⬅️ Volver al menú</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
