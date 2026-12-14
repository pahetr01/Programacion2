<?php

class Average {
    private $n1, $n2, $n3;

    public function __construct($n1, $n2, $n3) {
        $this->n1 = $n1;
        $this->n2 = $n2;
        $this->n3 = $n3;
    }

    public function calcularEImprimir() {
        $promedio = ($this->n1 + $this->n2 + $this->n3) / 3;
        return $promedio;
}

function printPromedio(){

 echo "Promedio: " . $promedio;

}

}

$avg = new Average(6, 8, 10);
$avg->calcularEImprimir();
