<?php
require_once "clases/Usuario.php";
$usuario = Usuario::obtener($_GET['id']);

if ($_POST) {
    Usuario::modificar($_GET['id'], $_POST['nombre'], $_POST['correo'], $_POST['telefono']);
    header("Location: listar.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/paginastyle.css">
</head>

<body class="bg-light">

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-primary-custom">
        <i class="bi bi-pencil-fill me-2"></i>Editar Usuario
    </h2>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <input class="form-control mb-3" name="nombre" value="<?= $usuario['nombre'] ?>" required>
        <input class="form-control mb-3" name="correo" value="<?= $usuario['correo'] ?>" required>
        <input class="form-control mb-3" name="telefono" value="<?= $usuario['telefono'] ?>" required>

        <button class="btn btn-primary-custom fw-bold">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>

</body>
</html>
