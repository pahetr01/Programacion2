<?php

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