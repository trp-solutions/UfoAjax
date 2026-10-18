<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$body = head('Socket','./site.js');
$body->at(['onload' => "Ufo.get('main','load.script.php');"]);

$center = $body->el('center');

$form = $center->el('form',[
	'id' => 'sampleform',
	'onsubmit' => "Ufo.post('main','form.script.php','sampleform'); return false;",
]);

$form->el('textarea',['id'=>'message','cols'=>100,'rows'=>20,'disabled']);
$form->el('br');

$form->el('input',[
	'name'=>'username',
	'id'=>'username',
	'placeholder'=>'Username',
	'required',
]);

$form->el('input',[
	'name'=>'text',
	'id'=>'text',
	'placeholder'=>'Text',
	'required',
]);

$form->el('button',['type'=>'submit'])->te('Send');
