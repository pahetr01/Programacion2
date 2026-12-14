<?php

class Persona
{
    private string $nombre;
    private int $edad;

    public function __construct(string $nombre, int $edad)
    {
        $this->setNombre($nombre);
        $this->setEdad($edad);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $nombreLimpio = trim($nombre);
        if ($nombreLimpio === "") {
            throw new InvalidArgumentException("El nombre no puede estar vacío.");
        }
        $this->nombre = $nombreLimpio;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function setEdad(int $edad): void
    {
        if ($edad < 0 || $edad > 120) {
            throw new InvalidArgumentException("La edad debe estar entre 0 y 120.");
        }
        $this->edad = $edad;
    }
}

// Ejemplo de uso
$persona = new Persona("Carlos", 25);
echo $persona->getNombre() . " - " . $persona->getEdad() . " años";