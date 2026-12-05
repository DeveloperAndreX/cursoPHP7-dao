<?php
// meu config.php sabe encontrar minhas classes: 

require_once("config.php");

$sql = new  Sql();

// encontrando essa classe: 

$usuarios = $this->sql->select("SELECT * FROM tb_usuarios");

echo json_encode($usuarios);


?>