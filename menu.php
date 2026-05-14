<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú Principal - Agenda Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #d7e1ec, #ffffff);
      min-height: 100vh;
    }

    .card-hover {
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }

    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.25);
    }

    .card-title {
      font-weight: bold;
    }

    .gradient-persona { background: linear-gradient(135deg, #28a745, #7bd88f); color: white; }
    .gradient-actividad { background: linear-gradient(135deg, #fd7e14, #ffb366); color: white; }
    .gradient-general { background: linear-gradient(135deg, #007bff, #66b3ff); color: white; }
  </style>
</head>
<body>
<div class="container py-5">
  <h1 class="text-center mb-5 text-primary">📅 Agenda - Menú Dashboard</h1>

  <!-- Sección Personas -->
  <h2 class="mb-3">Personas</h2>
  <div class="row g-4 mb-5">
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-persona text-center py-4" onclick="location.href='insertar1.html'">
        <i class="bi bi-person-plus-fill fs-1 mb-2"></i>
        <h5 class="card-title">Insertar Persona</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-persona text-center py-4" onclick="location.href='modificar.html'">
        <i class="bi bi-pencil-square fs-1 mb-2"></i>
        <h5 class="card-title">Modificar Persona</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-persona text-center py-4" onclick="location.href='eliminar1.html'">
        <i class="bi bi-person-dash-fill fs-1 mb-2"></i>
        <h5 class="card-title">Eliminar Persona</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-persona text-center py-4" onclick="location.href='listado1.php'">
        <i class="bi bi-people-fill fs-1 mb-2"></i>
        <h5 class="card-title">Listar Personas</h5>
      </div>
    </div>
  </div>

  <!-- Sección Actividades -->
  <h2 class="mb-3">Actividades</h2>
  <div class="row g-4 mb-5">
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-actividad text-center py-4" onclick="location.href='insert2.html'">
        <i class="bi bi-plus-square-fill fs-1 mb-2"></i>
        <h5 class="card-title">Insertar Actividad</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-actividad text-center py-4" onclick="location.href='modificar2.html'">
        <i class="bi bi-pencil-fill fs-1 mb-2"></i>
        <h5 class="card-title">Modificar Actividad</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-actividad text-center py-4" onclick="location.href='eliminar4.html'">
        <i class="bi bi-trash-fill fs-1 mb-2"></i>
        <h5 class="card-title">Eliminar Actividad</h5>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card card-hover gradient-actividad text-center py-4" onclick="location.href='listado2.php'">
        <i class="bi bi-card-list fs-1 mb-2"></i>
        <h5 class="card-title">Listar Actividades</h5>
      </div>
    </div>
  </div>

  <!-- Opciones Generales -->
  <h2 class="mb-3">Opciones Generales</h2>
  <div class="row g-4">
    <div class="col-md-4 col-sm-6">
      <div class="card card-hover gradient-general text-center py-4" onclick="location.href='eliminar3.php'">
        <i class="bi bi-trash2-fill fs-1 mb-2"></i>
        <h5 class="card-title">Eliminar todo el contenido</h5>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="card card-hover gradient-general text-center py-4" onclick="location.href='consulta.html'">
        <i class="bi bi-search fs-1 mb-2"></i>
        <h5 class="card-title">Consulta</h5>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="card card-hover gradient-general text-center py-4" onclick="location.href='menu.php'">
        <i class="bi bi-house-fill fs-1 mb-2"></i>
        <h5 class="card-title">Regresar</h5>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
