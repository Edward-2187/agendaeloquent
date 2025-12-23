<?php
require_once '../init.php';

use Formacom\Agenda\Models\Usuario;

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = Usuario::where('email', $_POST['email'])->first();

    if ($usuario && password_verify($_POST['password'], $usuario->password)) {
        $_SESSION['usuario_id'] = $usuario->id;
        header('Location: dashboard.php');
        exit;
    } else {
        $mensaje = 'Email o contraseña incorrectos';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/estilos">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-card-header">
            <h4>Login</h4>
        </div>

        <div class="login-card-body">

            <?php if ($mensaje): ?>
                <div class="alert alert-danger text-center">
                    <?= $mensaje ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

                <button class="btn login-btn text-white w-100 mb-2">
                    Ingresar
                </button>

                <div class="text-center">
                    <a href="registro.php">Registrarme</a>
                </div>
            </form>

        </div>

    </div>

</div>

</body>


</html>
