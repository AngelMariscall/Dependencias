<?php
require_once("../database/conexion.php");
require_once("../models/classdependencia.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mobiliario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">

  <h2 class="mb-4">Gestión de Mobiliario</h2>

  <div class="card shadow p-3 mb-4">
    <h5>Nuevo Mobiliario</h5>
    <form>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Número Inventario</label>
          <input type="text" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Dependencia</label>
          <select class="form-select">
            <option>Seleccionar...</option>
          </select>
        </div>
      </div>
      <button class="btn btn-primary">Guardar</button>
    </form>
  </div>

  <div class="card shadow p-3">
    <h5>Lista de Mobiliario</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Nombre</th><th>Inventario</th><th>Dependencia</th></tr></thead>
      <tbody><tr><td>1</td><td>Silla</td><td>INV-123</td><td>Sistemas</td></tr></tbody>
    </table>
  </div>

</div>

</body>
</html>
