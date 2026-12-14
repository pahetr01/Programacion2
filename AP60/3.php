<?php

class Coche
{
    private string $marca;
    private string $modelo;

    public function __construct(string $marca, string $modelo)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function setMarca(string $marca): void
    {
        $this->marca = $marca;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo): void
    {
        $this->modelo = $modelo;
    }

    public function mostrarInfo(): void
    {
        echo "Coche: {$this->marca} {$this->modelo}<br>";
    }
}

// Ejemplo de uso
$coche = new Coche("Toyota", "Corolla");
$coche->mostrarInfo(); // Coche: Toyota Corolla