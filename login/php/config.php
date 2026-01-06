<?php

define('DB_SERVIDOR', 'localhost');
define('DB_USUARIO', 'root'); 
define('DB_CLAVE', ''); 
define('DB_NOMBRE', 'shoesworld'); 


$conn = new mysqli(DB_SERVIDOR, DB_USUARIO, DB_CLAVE, DB_NOMBRE);


if ($conn->connect_error) {
    die("ERROR: No se pudo conectar a la base de datos. " . $conn->connect_error);
}
?>