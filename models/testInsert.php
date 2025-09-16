<?php
// Fichero testinsert.php
// Este fichero se encarga de probar la inserción de un usuario en la base de datos 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Comerciales.php';

$comerciales = new Comerciales();

if ($comerciales->insert_comercial("sdfsdfsd", "dfsdfsdf", "645435443", "645435443", "suu@gmail.com")) {
    echo "Adjunto insertado correctamente.";
} else {
    echo "Error al insertar Adjunto";
}

$comercial = $comerciales->get_comercial();

if ($comercial !== false) {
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
    print_r($comercial);
    print_r('</pre>');
} else {
    echo "Error al mostrar el adjunto";
}
