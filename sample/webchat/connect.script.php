<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$uid = TRP\UfoAjax\Ufo::websocket_accept_uid(['chat']);

if($uid) {
	TRP\UfoAjax\Ufo::websocket_subscribe('chat');
}
