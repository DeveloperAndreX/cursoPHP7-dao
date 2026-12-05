<?php
// meu config.php sabe encontrar minhas classes: 

require_once("config.php");

$sql = new  Sql(); // instanciando o Objeto; 

// encontrando essa classe: 

$user = $sql->select("SELECT * FROM tb_usuarios");

echo json_encode($user);


?>