<?php

require_once 'autoload3.php';

$perro = new Perro("Toby");
$gato = new Gato("Uñitas");

echo $perro->presentacion() . ": " . $perro->hacerSonido() . PHP_EOL . "<br>" ; 
echo $gato->presentacion() . ": " . $gato->hacerSonido() . PHP_EOL;