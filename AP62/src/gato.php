<?php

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