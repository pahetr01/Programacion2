<?php

class Triangulo {
    private $a, $b, $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function perimetro() {
        return $this->a + $this->b + $this->c;
    }

    public function area() {
        $s = $this->perimetro() / 2;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }
}

$t = new Triangulo(3, 4, 5);
echo "Perímetro: " . $t->perimetro() . "<br>";
echo "Área: " . $t->area();