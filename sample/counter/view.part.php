<?php
/*
UfoAjax is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/UfoAjax/blob/main/LICENSE
*/
declare(strict_types=1);
require_once __DIR__ . '/../header.php';

trigger_error('Errors go to console');

session_start();

$doc = new \TRP\HealDocument\HealDocument();
$strong = $doc->el('strong');
$strong->te('Count: '.($_SESSION['count'] ?? '-'));
$strong->el('br');
$strong->te('Updated: '.date('c'));

TRP\UfoAjax\Ufo::output('main', $doc);
