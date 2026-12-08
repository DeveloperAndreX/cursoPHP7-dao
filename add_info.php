<?php
//spl_autoload_register and spl_autoload_unregister();
spl_autoload_register(function($classe){

	$file = "class" . DIRECTORY_SEPARATOR .  $classe . ".php";

	if(file_exists($file)){
		 require_once($file);
	}else{
		try {
    	throw new Exception('Erro!');
	} catch (Exception $e) {
   		 echo ucfirst('Exceção capturada com sucesso!: '), $e->getMessage(), "\n";
	}
   }

});

?>