<?php

spl_autoload_register(function($className){

	if(file_exists("" . DIRECTORY_SEPARATOR . "" . $className . ".php") === true) {
		require_once ("" . DIRECTORY_SEPARATOR . $className . ".php");
	}else{
		throw new Exception("Não existe a function com o nome especidicado", 1);
		
	}

});









?>