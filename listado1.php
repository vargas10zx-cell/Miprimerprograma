<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Personas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #d7e1ec, #ffffff);">

<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-body">
      <h2 class="text-center text-primary mb-4">📋 Listado de Personas</h2>

      <?php
      $conexion = mysqli_connect("localhost", "root", "", "agenda") 
          or die("<div class='alert alert-danger text-center'>Problemas con la conexión</div>");

      $registros = mysqli_query($conexion, "SELECT idpersona, nombre, direccion, telefono, correo FROM personas") 
          or die("<div class='alert alert-danger text-center'>Problemas en el SELECT: " . mysqli_error($conexion) . "</div>");

      if (mysqli_num_rows($registros) > 0) {
          echo "<div class='table-responsive'>";
          echo "<table class='table table-bordered table-striped table-hover'>";
          echo "<thead class='table-primary text-center'>
                  <tr>
                    <th>ID Persona</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                  </tr>
                </thead>
                <tbody>";

          while ($reg = mysqli_fetch_array($registros)) {
              echo "<tr>
                      <td class='text-center'>{$reg['idpersona']}</td>
                      <td>{$reg['nombre']}</td>
                      <td>{$reg['direccion']}</td>
                      <td>{$reg['telefono']}</td>
                      <td>{$reg['correo']}</td>
                    </tr>";
          }

          echo "</tbody></table></div>";
      } else {
          echo "<div class='alert alert-warning text-center'>No hay personas registradas aún.</div>";
      }

      mysqli_close($conexion);
      ?>

      <div class="text-center mt-4">
        <a href="menu.php" class="btn btn-primary">⬅️ Regresar al menú</a>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
