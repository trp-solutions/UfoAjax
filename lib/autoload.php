<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
namespace TRP\UfoAjax;

spl_autoload_register(function($name){
	if(str_starts_with($name, 'TRP\UfoAjax\\')){
		$file = __DIR__.'/'.implode('/',array_slice(explode('\\',$name), 2)).'.php';
		if(file_exists($file)){
			require_once $file;
		}
	}
});
