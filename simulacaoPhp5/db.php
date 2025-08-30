<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "testdb";

$link = mysql_connect($servidor, $usuario, $senha);
mysql_select_db($banco, $link);
?>
