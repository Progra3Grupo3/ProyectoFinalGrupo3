<?php
/*
Las variables en PHP empiezan con $.
?? '' significa "si no llegó nada, usá un texto vacío".
trim quita los espacios de los extremos.
El punto (.) une textos.
htmlspecialchars evita que alguien meta código HTML o JavaScript en la página.
*/
$nombre = trim($_POST['nombre'] ?? '');

if ($nombre === '') {
    echo "Falta el nombre.";
} else {
    echo "Hola, " . htmlspecialchars($nombre);
}