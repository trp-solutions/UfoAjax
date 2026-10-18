<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// simple validation
if($email !== 'test' || $password !== 'test') {
	TRP\UfoAjax\Ufo::output('message','<strong style="color:red">Invalid login</strong>');
	TRP\UfoAjax\Ufo::attribute('email','style','color:orange');
	TRP\UfoAjax\Ufo::attribute('password','style','color:orange');
	exit;
}

// success
TRP\UfoAjax\Ufo::output('message','<strong style="color:green">Login successful!</strong>');

// clear inputs
TRP\UfoAjax\Ufo::attribute('email','style',null);
TRP\UfoAjax\Ufo::attribute('password','style',null);
