<?php
spl_autoload_register(function($classe){

	$file = $classe . ".php";

	if(file_exists($file)){
		 require_once($file);
	}else{
		var_dump($file);
   }
});







?>