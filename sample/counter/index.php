<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

$body = head('Counter');
$body->at(['onload' => "Ufo.interval('main',10);Ufo.get('main','view.part.php');"]);

$center = $body->el('center');
$main = $center->el('div')->at(['id'=>'main'])->te('loading...');

$center->el('button')->te('Increase')->at(['onclick'=>"Ufo.get('call','change.script.php?increase');"]);
$center->el('button')->te('Reset')->at(['onclick'=>"Ufo.get('call','change.script.php?reset');"]);
