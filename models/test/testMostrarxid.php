<?php
// Fichero testMostrar.php
// Este fichero se encarga de probar la muestra de los usuarios en la base de datos
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Contactos.php';

$contactos = new Contactos();
$contacto = $contactos->get_contacto();

if ($contacto !== false) {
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
    print_r($contacto);
    print_r('</pre>');
} else {
    echo "Error al mostrar el producto";
}


$contacto = $contactos->get_contactoxid(3);

if ($contacto !== false) {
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
    print_r($contacto);
    print_r('</pre>');
} else {
    echo "Error al mostrar el producto";
}
