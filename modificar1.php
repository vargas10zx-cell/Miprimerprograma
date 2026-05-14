<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modificar Persona</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <!-- Encabezado general -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <span class="navbar-brand fw-bold">🗂️ Agenda Personal</span>
      <span class="text-white">Sistema de Gestión</span>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="card shadow-lg">
      <div class="card-header bg-info text-white text-center">
        <h2>Modificar Persona</h2>
      </div>
      <div class="card-body">
        <?php
        $conexion = mysqli_connect("localhost", "root", "", "agenda") 
            or die("Problemas con la conexión");

        $idpersona = $_POST['idpersona'];

        $consulta = mysqli_query($conexion, "SELECT * FROM personas WHERE idpersona='$idpersona'")
            or die("Problemas en la consulta: " . mysqli_error($conexion));

        if ($reg = mysqli_fetch_array($consulta)) {
        ?>
          <h4 class="text-primary mb-3">Datos actuales de <?php echo $reg['nombre']; ?></h4>
          <form action="modificar11.php" method="post">
            <input type="hidden" name="idpersona" value="<?php echo $reg['idpersona']; ?>">

            <div class="mb-3">
              <label class="form-label">Nombre:</label>
              <input type="text" name="nombre" value="<?php echo $reg['nombre']; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Dirección:</label>
              <input type="text" name="direccion" value="<?php echo $reg['direccion']; ?>" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label">Teléfono:</label>
              <input type="text" name="telefono" value="<?php echo $reg['telefono']; ?>" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label">Correo:</label>
              <input type="email" name="correo" value="<?php echo $reg['correo']; ?>" class="form-control">
            </div>

            <div class="text-center">
              <input type="submit" value="Guardar Cambios" class="btn btn-success">
              <a href="menu.php" class="btn btn-secondary ms-2">Cancelar</a>
            </div>
          </form>
        <?php
        } else {
            echo "<div class='alert alert-danger text-center'>No existe una persona con el ID $idpersona.</div>";
            echo "<div class='text-center'><a href='modificar.html' class='btn btn-warning'>Intentar de nuevo</a></div>";
        }

        mysqli_close($conexion);
        ?>
      </div>
    </div>
  </div>
</body>
</html>
