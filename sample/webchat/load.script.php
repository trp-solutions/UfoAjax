<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

TRP\UfoAjax\Ufo::call('ws_connect','ws://127.0.0.1', 8080, 'connect.script.php');

if (!isset($_SESSION['chat'])) {
	$_SESSION['chat'] = [];
}
