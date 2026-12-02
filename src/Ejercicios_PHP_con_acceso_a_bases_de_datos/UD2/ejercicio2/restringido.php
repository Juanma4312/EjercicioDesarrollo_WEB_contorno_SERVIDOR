<?php
require_once("funciones.php");

session_start();

if (isset($_COOKIE[session_name()])) {
    // El último parámetro (true) es el HttpOnly
    setcookie(session_name(), session_id(), 0, '/', '', false, true);
}


// 2. Comprobar que está logueado; si no, echarlo al login
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header("Location: login.php");
    exit;
}

// 3. Renovar la cookie de sesión cada 10 minutos (600 segundos)
$tiempoLimite = 600; 

if (!isset($_SESSION['ultima_renovacion'])) {
    $_SESSION['ultima_renovacion'] = time();
} elseif (time() - $_SESSION['ultima_renovacion'] >= $tiempoLimite) {
    session_regenerate_id(true);
    $_SESSION['ultima_renovacion'] = time();
}

//No te redirijo a login

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sección restringida</title>
</head>
<body>
    <h1>Sección restringida</h1>
    Estás logueado con el usuario <?= $_SESSION['nic'] ?>. Pulsa aquí para salir: <a href="logout.php">Logout</a>
    <p>
        Esta sección esta restringida solo para los usuarios que están registrados.
    </p>
</body>
</html>