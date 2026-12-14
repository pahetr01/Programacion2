<?php
require "coche.php";

$coche1= new Coche();
$coche1->marca = "ferrari";
echo "$coche1->marca <br>";
$coche1->arrancar();

