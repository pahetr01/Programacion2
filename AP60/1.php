<?php

class Coche {
    public $marca;
    public $modelo;

    public function mostrarInfo() {
        echo "Coche: " . $this->marca . " " . $this->modelo . "<br>";
    }
}

$coche = new Coche();
$coche->marca = "Toyota";
$coche->modelo = "Corolla";
$coche->mostrarInfo();