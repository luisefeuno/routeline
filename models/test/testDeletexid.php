<?php
// Fichero testupdate.php
// Este fichero se encarga de probar la inserción de un usuario en la base de datos 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Comerciales.php';

$comerciales = new Comerciales();

//updateUsuario(int $id, string $nombre, string $telefono, string $email)

$id = 3;
if ($productos->delete_productoxid($id)) {
    echo "Comercial {$id} borrado correctamente.";
} else {
    echo "Error al borrar el comercial: {$id}.";
}


$comercial = $comerciales->get_comercial();
print_r('<pre>');
print_r($comercial);
print_r('</pre>');
