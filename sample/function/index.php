<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$body = head('Function','./site.js');
$center = $body->el('center');

$center->el('button')->te('Call')->at([
	'onclick'=>"Ufo.get('main','call.script.php');",
]);
