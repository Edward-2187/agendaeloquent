

<?php
require_once '../init.php';

use Formacom\Agenda\Models\Usuario;
$usuario = Usuario::find(1);
echo $usuario->nombre;

// PROTECCIÓN DE RUTA
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario = Usuario::find($_SESSION['usuario_id']);
$contactos = $usuario->contactos;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos">
</head>
<body class="container mt-4">

<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container-fluid">
        <span class="navbar-brand">Agenda</span>
        <div class="d-flex">
            <span class="me-3">Usuario: <strong><?= $usuario->nombre ?></strong></span>
            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
        </div>
    </div>
</nav>

<h3>Mis Contactos</h3>

<a href="crear.php" class="btn btn-primary mb-3">➕ Nuevo Contacto</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contactos as $contacto): ?>
        <tr>
            <td><?= $contacto->nombre ?></td>
            <td><?= $contacto->telefono ?></td>
            <td>
                <a href="editar.php?id=<?= $contacto->contacto_id ?>" class="btn btn-warning btn-sm">✏️</a>
                <a href="borrar.php?id=<?= $contacto->contacto_id ?>" class="btn btn-danger btn-sm">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
