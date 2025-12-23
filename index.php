<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/database.php';

use Formacom\Agenda\Models\Usuario;

$usuario=new Usuario();
$usuario->nombre="Juan";
$usuario->email="juan@gmail.com";
$usuario->password=password_hash("1234", PASSWORD_DEFAULT);
$usuario->save();


header('Location: public/login.php');
exit;
