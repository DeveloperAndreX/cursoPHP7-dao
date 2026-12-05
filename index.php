<?php
// meu config.php sabe encontrar minhas classes:
 
require_once("config.php");
require_once ("add_info.php");

$sql = new  Sql(); // instanciando o Objeto; 
$obj = new Dados_adicionais(PHP_VERSION, PHP_VERSION_ID, date('d/m/y h:i:s')); // instanciando objeto 


$root = new Usuario();

$root->loadByid(3);

echo $root;

/*
$user = $sql->select("SELECT * FROM tb_usuarios");
echo json_encode($user);
// echo json_encode($obj);
*/




?>