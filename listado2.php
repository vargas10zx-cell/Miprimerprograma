<html>
<head>
  <title>Listado General de Agendas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background: linear-gradient(135deg, #d7e1ec, #ffffff);">

<?php
$conexion = mysqli_connect("localhost", "root", "", "agenda") 
    or die("Problemas con la conexión");

$registros = mysqli_query($conexion, "SELECT idactividades, idpersona, fecha, hora, actividades, observaciones
                        FROM actividades") 
    or die("Problemas en el select: " . mysqli_error($conexion));

while ($reg = mysqli_fetch_array($registros)) {
    echo "ID Actividades: " . $reg['idactividades'] . "<br>";
    echo "ID Persona: " . $reg['idpersona'] . "<br>";
    echo "Fecha: " . $reg['fecha'] . "<br>";
    echo "hora: " . $reg['hora'] . "<br>";
    echo "Actividades: " . $reg['actividades'] . "<br>";
    echo "Observaciones: " . $reg['observaciones'] . "<br>";
    echo "<hr>";
}

mysqli_close($conexion);
?>

</body>
</html>