<?php
require_once("funciones.php");
session_start();



//AL principio de todo comproabr si me entra por post la cookie o por get 
//Con esto compruebo si está logeado ya, y si esta cambio la variable de session a true
$nic = $_COOKIE['remember_nic']??'';

if (isset($_POST['nic']) && isset($_POST['pass'])  ) {
    $nic = $_POST['nic'];
    if(comprobar_usuario($nic,$_POST['pass'])){
        $_SESSION['logueado'] = true;
        $_SESSION['nic'] = $nic;
        $_SESSION['ultima_renovacion'] = time();

        if (isset($_POST['recuerdame'])) {
            setcookie("remember_nic",$nic, time()+2592000);
        }   
    }
}

/**Chuleta 
 session_name()
 session_id();
 * 
*/
//No puedo utilizar esto isset(session_name()) ?? tonces como saco el nombre para saber si existe


// 2. Renovar la cookie de sesión cada 10 minutos (600 segundos)
// $tiempoLimite = 600; // 10 minutos * 60 segundos

// if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    
//     // Si es la primera vez que entra, guardamos la hora actual
//     if (!isset($_SESSION['ultima_renovacion'])) {
//         $_SESSION['ultima_renovacion'] = time();
//     } 
//     // Si ya han pasado 10 minutos o más desde la última renovación
//     elseif (time() - $_SESSION['ultima_renovacion'] >= $tiempoLimite) {
        
//         // Genera un nuevo ID de sesión y borra el antiguo del servidor (true)
//         // Todos los datos de $_SESSION (como $_SESSION['nic']) se conservan solos
//         session_regenerate_id(true);
//         //o Hacer session destroy  session start
        
//         // Reiniciamos el contador para los próximos 10 minutos
//         $_SESSION['ultima_renovacion'] = time();
//     }
// }
//No puedo acceder a restringido no se porque

//Si es logead lo mando a restringido
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header("Location: restringido.php");
    exit;
}



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <fieldset>
        <form action="" method="post">
            <label for="nic">Nombre de usuario (nic)</label><br>
            <input type="text" name="nic" value=" <?=htmlspecialchars($nic)?>"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <label for="recuerdame">Recuerdame</label>
            <input type="checkbox" name="recuerdame" <?=isset($_COOKIE['remember_nic'])?'checked':''?>><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>
    
</body>
</html>