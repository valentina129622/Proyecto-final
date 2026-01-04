<?php
require_once "clases/Usuario.php";

if ($_POST) {
    Usuario::insertar($_POST['nombre'], $_POST['correo'], $_POST['telefono']);
    header("Location: listar.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Usuario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/paginastyle.css">
</head>

<body class="bg-light">

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-primary-custom">
        <i class="bi bi-person-plus-fill me-2"></i>Registro de Usuario
    </h2>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <input class="form-control mb-3" name="nombre" placeholder="Nombre" required>
        <input class="form-control mb-3" name="correo" placeholder="Correo" required>
        <input class="form-control mb-3" name="telefono" placeholder="Teléfono" required>

        <button class="btn btn-primary-custom fw-bold">
            <i class="bi bi-save-fill me-2"></i>Registrar
        </button>

        <a href="listar.php" class="btn btn-secondary ms-2">Ver Usuarios</a>
    </form>
</div>

</body>
</html>
