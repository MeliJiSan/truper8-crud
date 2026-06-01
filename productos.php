<?php include("menu.php"); ?>

<?php
include("conexion.php");
$result = $conn->query("SELECT * FROM herramientas");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos - Ferretería Truper</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include("menu.php"); ?>
  <div class="container mt-4">
    <h2 class="text-warning">Nuestros Productos</h2>
    <table class="table table-striped">
      <thead class="table-dark">
        <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th></tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['nombre'] ?></td>
          <td>$<?= $row['precio'] ?></td>
          <td><?= $row['stock'] ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>
