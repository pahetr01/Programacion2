<?php

class Animal
{
    public string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function hacerSonido(): string
    {
        return "Sonido genérico";
    }

    public function presentacion(): string
    {
        return "Soy un animal llamado " . $this->nombre;
    }
}

class Perro extends Animal
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre);
    }

    public function hacerSonido(): string
    {
        return "Guau";
    }

    public function presentacion(): string
    {
        return "Soy un perro llamado " . $this->nombre;
    }
}

class Gato extends Animal
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre);
    }

    public function hacerSonido(): string
    {
        return "Miau";
    }

    public function presentacion(): string
    {
        return "Soy un gato llamado " . $this->nombre;
    }
}

$perro = new Perro("Toby");
$gato = new Gato("Uñitas");

echo $perro->presentacion() . ": " . $perro->hacerSonido() . "<br>";
echo $gato->presentacion() . ": " . $gato->hacerSonido() . "<br>";