<?php
require_once("funciones.php");
session_start();
$_SESSION['logueado'] = false;


//AL principio de todo comproabr si me entra por post la cookie o por get 
//Con esto compruebo si está logeado ya, y si esta cambio la variable de session a true
$nic = $_COOKIE['remember_nic']??'';

if (isset($_POST['nic']) && isset($_POST['pass'])  ) {
    $nic = $_POST['nic'];
    if(comprobar_usuario($nic,$_POST['pass'])){
        $_SESSION['logueado'] = true;
        $_SESSION['nic'] = $nic;
        //me guardo el timepo en una variable de session cuando se loguea
        $_SESSION['t_ini'] = time();

        if ($_POST['recuerdame']) {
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
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(),session_id(),0,'','',false,true);
}

$_SESSION['t_ini2'] = time() + 5;

if ($_SESSION['logueado'] == true){
    $_SESSION['tiempoFin'] = $_SESSION['t_ini2'] - $_SESSION['t_ini'];
    if ($_SESSION['tiempoFin'] == 0) {

        //Antes de destruir la sesion tengo que guardar los datos para que cuando se renueve mater el resto
       $datosGuardados = $_SESSION['nic']; 

        session_destroy();

        session_start();
    
        //Me falta hacer algo

    }
}

//Si es logead lo mando a restringido
if ($_SESSION['logeado'] == true) {
    header("Location: restringido.php");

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
            <input type="text" name="nic" value=" <?= $nic ?>"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <label for="recuerdame">Recuerdame</label>
            <input type="checkbox" name="recuerdame" <?=  isset($_COOKIE['remember_nic'])?'checked':''?>><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>
    
</body>
</html>