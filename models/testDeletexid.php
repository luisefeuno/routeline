<?php
// Fichero testupdate.php
// Este fichero se encarga de probar la inserción de un usuario en la base de datos 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Metodos.php';

$metodos = new Metodos();

//updateUsuario(int $id, string $nombre, string $telefono, string $email)

$id = 0;
if ($metodos->delete_metodoxid($id)) {
    echo "Metodo {$id} borrado correctamente.";
} else {
    echo "Error al borrar el metodo: {$id}.";
}


$metodo = $metodos->get_metodo();
print_r('<pre>');
print_r($metodo);
print_r('</pre>');
