<?php
<?php include("menu.php"); ?>

include("conexion.php");
$result = $conn->query("SELECT * FROM herramientas");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <title>Admin - Ferretería Truper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2 class="text-center text-warning">Gestión de Herramientas</h2>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['precio'] ?></td>
                <td><?= $row['stock'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro que deseas eliminar este registro?');">Eliminar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="insertar.php" class="btn btn-success">Agregar Nuevo</a>
</body>
</html>
