<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

session_start();

if(!isset($_SESSION['count']) || isset($_GET['reset'])) {
	TRP\UfoAjax\Ufo::log('reset');
	$_SESSION['count'] = 0;
}

if(isset($_GET['increase'])) {
	TRP\UfoAjax\Ufo::log('increase');
	$_SESSION['count']++;
}

TRP\UfoAjax\Ufo::update('main');
