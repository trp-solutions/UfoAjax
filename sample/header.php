<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);

require_once __DIR__ . '/../lib/autoload.php';
require_once __DIR__ . '/../../HealDocument/lib/autoload.php';

define('UFO_WEBSOCKET_HOST', '127.0.0.1');
define('UFO_WEBSOCKET_BACKEND_PORT', 8081);

function head(string $title, ?string $customjs = null) : TRP\HealDocument\Element {
	global $doc;
	$doc = new \TRP\HealDocument\HealDocument();
	register_shutdown_function('echodoc');

	$html = $doc->el('html');
	$head = $html->el('head');
	$head->el('meta')->at(['charset'=>'utf-8']);
	$head->el('title')->te('UfoAjax :: '.$title);
	$head->el('script',['src'=>'../../lib/Ufo.js']);
	$body = $html->el('body');
	if($customjs) {
		$head->el('script',['src'=>$customjs]);
	}
	$body->el('center')->el('h1')->te('UfoAjax :: '.$title);
	return $body;
}

function echodoc() {
	global $doc;
	echo $doc;
}
