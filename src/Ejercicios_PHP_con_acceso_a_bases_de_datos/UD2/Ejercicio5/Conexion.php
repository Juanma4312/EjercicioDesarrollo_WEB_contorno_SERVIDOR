<?php
//Establecemos la conexion con la base de datos
define('DB_DSN','mysql:host=db;dbname=e_335');
define('DB_USER','root');
define('DB_PASS','root');

function conexion_bd() {
    try {
        $db = new PDO(DB_DSN, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        die('Fallo en la conexion de la base de datos.' .$e->getMessage());
    }

    return $db;
}

//Listamos el carrito que ya tenemos
function obtener_productos() {
    $db = conexion_bd();
    $stmt = $db->query("SELECT * FROM PRODUCTO"); 
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

function obetener_productoID($id_producto){
    $db = conexion_bd();
    $sql = "select * from producto where id_producto = ?";

    $query = $db->prepare($sql);
    $query-> bindParam(1, $id_producto);
    $query-> execute();

    return $query->fetch(PDO::FETCH_ASSOC);
}


?>