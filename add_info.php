<?php
spl_autoload_register(function($classe){

	$file = $classe . ".php";

	if(file_exists($file)){
		 require_once($file);
	}else{
		// usar aqui o Try Catch
   }
});

// verificar como funciona para adicionar mais funcions spl_autoload_register. no mesmo arquivo sem ter que criar um separado; 







?>