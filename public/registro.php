<?php
require_once '../init.php';

use Formacom\Agenda\Models\Usuario;

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['nombre']) && !empty($_POST['email']) && !empty($_POST['password'])) {

        Usuario::create([
            'nombre'   => $_POST['nombre'],
            'email'    => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT)
        ]);

        header('Location: login.php');
        exit;
    } else {
        $mensaje = 'Todos los campos son obligatorios';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos">
</head>
<body class="container mt-5">

<h2>Registro de Usuario</h2>

<?php if ($mensaje): ?>
<div class="alert alert-danger"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST">
    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Contraseña" required>
    <button class="btn btn-primary">Registrarse</button>
    <a href="login.php" class="btn btn-link">Ya tengo cuenta</a>
</form>

</body>
</html>
