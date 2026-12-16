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