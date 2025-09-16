

<?php
// Fichero testMostrar.php
// Este fichero se encarga de probar la muestra de los usuarios en la base de datos
//verificarUsuario
error_reporting(E_ALL);
ini_set('display_errors', 1);

//require_once 'Llamadas.php';
require_once 'Login.php';
//$llamadas = new Llamadas();
$logins = new Login();
//$llamada = $llamadas->get_llamada();
$login = $logins->verificarUsuario("luis@gmail.com", "0fcc23c449980e35b30c0f77fd125dc5");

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
    echo "Error al mostrar la llamada";
}


//$llamada = $llamadas->get_llamadaxid(1);

//if ($llamada !== false) {
    // Primera forma de mostrar los usuarios
    /*    foreach ($usuarios as $usuario) {
        echo "ID: " . $usuario['id'] . "<br>";
        echo "Nombre: " . $usuario['nombre'] . "<br>";
        echo "Teléfono: " . $usuario['telefono'] . "<br>";
        echo "Email: " . $usuario['email'] . "<br>";
        echo "<hr>";
    }*/

    // Segunda forma de mostrar los usuarios
    //print_r('<pre>');
    //print_r($llamada);
    //print_r('</pre>');
//} else {
    echo "Error al mostrar la llamada";
//}
