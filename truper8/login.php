<?php
if ($_POST) {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    if ($user == "tunumcontrol@itoaxaca.edu.mx" && $pass == "numcontrolTSO") {
        header("Location: admin.php");
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Ferretería Truper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-warning">Acceso al Sistema</h2>
        <form method="POST" class="p-4 border rounded bg-white shadow">
            <div class="mb-3">
                <label>Usuario</label>
                <input type="text" name="usuario" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Ingresar</button>
        </form>
    </div>
</body>
</html>
