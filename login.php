<?php
require_once 'conexion/conexion.php';
require_once 'conexion/baseDatos.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

<form action="" method="POST">
    <label for="usuario">Usuario:</label>
    <input type="text" id="usuario" name="usuario" required>
    <br>

    <label for="pass">Contraseña:</label>
    <input type="password" id="pass" name="pass" required>
    <br>

    <input type="submit" value="Iniciar Sesión">
</form>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = $_POST['usuario'];
    $contraseña = $_POST['pass'];

    $con = new conexion("localhost", "root", "", "practica4");
    $pdo = $con->conectar();
    $bd = new BaseDatos($pdo);
    $user = $bd->login($usuario, $contraseña);

    if ($user) {
        unset($user['password']);
        $_SESSION['usuario'] = $user;

        if ($user['tipo'] === 'administrativo') {
            header("Location: administrador.php");
            exit;
        } elseif ($user['tipo'] === 'profesor') {
            header("Location: profesor.php");
            exit;
        }
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
}
?>
