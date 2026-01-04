<?php
require_once "clases/Usuario.php";
$usuarios = Usuario::listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios Registrados</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/paginastyle.css">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-people-fill text-primary-custom me-2"></i>
            Gestión de Usuarios
        </h2>

        <a href="index.php" class="btn btn-primary-custom fw-bold">
            <i class="bi bi-plus-circle-fill me-2"></i>Nuevo Usuario
        </a>
    </div>

    <div class="table-responsive bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark-custom">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= $u['nombre'] ?></td>
                    <td><?= $u['correo'] ?></td>
                    <td><?= $u['telefono'] ?></td>
                    <td class="text-center">
                        <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-info-custom btn-sm me-1">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <a href="eliminar.php?id=<?= $u['id'] ?>" class="btn btn-danger-custom btn-sm"
                           onclick="return confirm('¿Eliminar usuario?')">
                            <i class="bi bi-trash-fill"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>

        </table>
    </div>
</div>

</body>
</html>
