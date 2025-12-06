<?php
require_once("../database/conexion.php");
require_once("../models/classdependencia.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asignaciones</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">

  <h2 class="mb-4">Asignación de Mobiliario</h2>

  <div class="card shadow p-3 mb-4">
    <h5>Nueva Asignación</h5>
    <form>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label>Empleado</label>
          <select class="form-select">
            <option>Seleccionar...</option>
          </select>
        </div>

        <div class="col-md-4 mb-3">
          <label>Mobiliario</label>
          <select class="form-select">
            <option>Seleccionar...</option>
          </select>
        </div>

        <div class="col-md-4 mb-3">
          <label>Fecha</label>
          <input type="date" class="form-control">
        </div>
      </div>
      <button class="btn btn-primary">Guardar</button>
    </form>
  </div>

  <div class="card shadow p-3">
    <h5>Lista de Asignaciones</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Empleado</th><th>Mobiliario</th><th>Fecha</th></tr></thead>
      <tbody><tr><td>1</td><td>Ana</td><td>Silla</td><td>2025-01-01</td></tr></tbody>
    </table>
  </div>

</div>

</body>
</html>
