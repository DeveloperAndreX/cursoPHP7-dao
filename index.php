<?php
// meu config.php sabe encontrar minhas classes:
 
require_once("config.php");
require_once ("add_info.php");

// variaveis de versão:

$version = PHP_VERSION;
$php_id = PHP_VERSION_ID;
$datetime = date('d/m/y h:i:s');

$sql = new  Sql(); // instanciando o Objeto; 
$obj = new Dados_adicionais($version, $php_id, $datetime); // instanciando objeto 
$root = new Usuario();

$root->loadByid(3);


echo $root;
echo "<br/>";
echo $obj; // usando o metodo toString();

/*
$user = $sql->select("SELECT * FROM tb_usuarios");
echo json_encode($user);
// echo json_encode($obj);
*/




?>