<?php

require_once 'modelo/auto.php';
require_once 'modelo/motor.php';

$m = new Motor();
$m->Tipo = '1.8';
$m->Potencia = '200hp';
$m->Combustible = '40lts';


$a = new Auto();
$a->Marca = 'Audi';
$a->Modelo = '2026';
$a->Color = 'Rojo';
$a->Motor = $m;

$a->MostrarAuto();