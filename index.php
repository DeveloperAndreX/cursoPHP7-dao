<?php
// meu config.php sabe encontrar minhas classes: 

require_once("config.php");

$sql = new new Sql();

// encontrando essa classe: 

$usuarios = $sql->select("SELECT * FROM tb_usuarios");

echo $json_encode($usuarios);


?>