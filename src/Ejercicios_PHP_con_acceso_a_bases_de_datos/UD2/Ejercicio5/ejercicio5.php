<!-- 
 Ejercicio 5: Implementar un carrito de compras

    Crea un sistema de carrito de compras sencillo:
        Usa una sesión para guardar una lista de productos seleccionados por el usuario.
        El carrito debe permitir añadir, eliminar y mostrar productos.
    Implementa cookies para recordar al usuario:
        Guarda una cookie con un identificador único del carrito de compras que dure 2 días.
        Si el usuario vuelve a la página antes de que la cookie expire, la sesión debe restablecerse con los productos previamente agregados.
    Asegúrate de que el carrito se reinicie correctamente si la cookie o la sesión expiran. 
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Carrito de Compras</title>
</head>
<body>

    <h1>Catálogo de Productos</h1>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Acción</th>
            </tr>
        </thead>    
        <tbody>
            <!-- Aquí irá tu bucle PHP (foreach / while) recorriendo los productos de la BD -->
            <tr>
                <!-- voy a hacer la conexion primero falta hacer forech para lista toda la tabla -->
                <td>Laptop</td>
                <td>Portátil con 16GB RAM y 512GB SSD</td>
                <td>899.99 €</td>
                <td>
                    <form action="" method="post">
                        <!-- Cambia el value por el id_producto de la BD -->
                        <input type="hidden" name="id_producto" value="1">
                        <button type="submit" name="agregar">Añadir al carrito</button>
                    </form>
                </td>
            </tr>
            <!-- Fin del bucle -->
        </tbody>
    </table>

    <hr>

    <!-- Sección simple para mostrar el carrito cuando lo programes -->
    <h2>Tu Carrito</h2>
    <ul>
        <!-- Aquí irá el bucle de $_SESSION['carrito'] -->
        <li>
            Laptop - 899.99 €
            <form action="" method="post" style="display:inline;">
                <input type="hidden" name="id_producto" value="1">
                <button type="submit" name="eliminar">Eliminar</button>
            </form>
        </li>
    </ul>

</body>
</html>
