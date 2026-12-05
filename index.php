<?php
// meu config.php sabe encontrar minhas classes:
 
require_once("config.php");
require_once ("add_info.php");

$sql = new  Sql(); // instanciando o Objeto; 
$obj = new Dados_adicionais(); // instanciando objeto 

// encontrando essa classe: 

$user = $sql->select("SELECT * FROM tb_usuarios");
echo json_encode($user);
echo json_encode($obj->setPHP_info());




?>