<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$body = head('Form');
$center = $body->el('center');

$form = $center->el('form')->at([
	'id' => 'sampleform',
	'onsubmit' => "Ufo.post('main','form.script.php','sampleform'); return false;",
]);

$form->el('input',[
	'name'=>'email',
	'id'=>'email',
	'placeholder'=>'Username (test)',
	'required',
]);

$form->el('br');

$form->el('input',[
	'type'=>'password', 
	'name'=>'password',
	'id'=>'password',
	'placeholder'=>'Password (test)',
	'required',
]);

$form->el('br');

// error message
$form->el('span',['id'=>'message']);

$form->el('br');

$form->el('button')->te('Login')->at([
	'type'=>'submit',
	'class'=>'btn btn-primary mt-3'
]);
