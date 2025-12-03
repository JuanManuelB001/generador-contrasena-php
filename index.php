<?php
include_once("password.php");

$psswd = new Password(3);


echo "Contrasena numerica normal: <br>";
$psswd->mostrarLista($psswd->getCont());

echo "Contrasena encriptada normal: <br>";
$psswd->mostrarLista($psswd->getIncriptar());
?>