<?php
// meu config.php sabe encontrar minhas classes:
 
require_once("config.php");
require_once ("add_info.php");

// variaveis de versão:

$version = PHP_VERSION;
$php_id = PHP_VERSION_ID;

$sql = new  Sql(); // instanciando o Objeto;
$obj = new Dados_adicionais($version, $php_id); // instanciando objeto.

//$root = new Usuario();

// carrega um usuario;
//$root->loadByid(3);
//echo $root;


// Carrega uma lista de Usuarios
//$lista =  Usuario::getList();
//echo json_encode($lista);

//$search = Usuario::search("an");
//echo json_encode($search);

//carrega um usuario usando um login e a senha
//$usuario = new Usuario();
//$usuario->login("anderson","134655");

//echo $usuario;

//$aluno = new Usuario("Aluno", "@lun0");
//$aluno->insert();
//echo $aluno;
/*
$update = new Usuario();
//$update->loadByid(2);
$update->update("Melissa","!@#$$%%&");
*/
$usuario = new Usuario();

$usuario->loadByid(7);

$usuario->delete();

echo $usuario;
//echo $update;
$update  = Usuario::getList();
echo json_encode($update);
echo "<br/>";
echo $obj;


//$update->update("andre", "1235546");
//echo $update; 
//echo "<br>";
//echo $obj; // usando o metodo toString();
//echo "<br>";
//echo "<hr>";

?>