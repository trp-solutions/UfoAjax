<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

//if message was in request
$text = $_POST['text'] ?? null;
$username = $_POST['username'] ?? null;

// publish to webchat
if ($text !== null && $text !== '') {
	TRP\UfoAjax\Ufo::websocket_message('chat', '['.$username.'] '.$text);
}

echo TRP\UfoAjax\Ufo::nop();
