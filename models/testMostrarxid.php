<?php
// Fichero testMostrar.php
// Este fichero se encarga de probar la muestra de los usuarios en la base de datos
error_reporting(E_ALL);
ini_set('display_errors', 1);

//require_once 'Llamadas.php';

//$llamadas = new Llamadas();
//$llamada = $llamadas->get_llamada();
require_once 'Login.php';
$logins = new Login();
//$login = $logins->verificarUsuario("luis@gmail.com", "0fcc23c449980e35b30c0f77fd125dc5");
$login = $logins->get_token_x_correo("luis@gmail.com");

if ($login !== false) {
    // Primera forma de mostrar los usuarios
    /*    foreach ($usuarios as $usuario) {
        echo "ID: " . $usuario['id'] . "<br>";
        echo "Nombre: " . $usuario['nombre'] . "<br>";
        echo "Teléfono: " . $usuario['telefono'] . "<br>";
        echo "Email: " . $usuario['email'] . "<br>";
        echo "<hr>";
    }*/

    // Segunda forma de mostrar los usuarios
    print_r('<pre>');
    print_r($login);
    print_r('</pre>');
} else {
    echo "Error al mostrar el producto";
}

