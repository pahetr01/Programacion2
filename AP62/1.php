<?php
// Animal.php
class Animal
{
    public string $nombre;

    public function hacerSonido(): string
    {
        return "Sonido genérico";
    }
}

// Perro.php
class Perro extends Animal
{
    public function hacerSonido(): string
    {
        return "Guau";
    }
}

// Gato.php
class Gato extends Animal
{
    public function hacerSonido(): string
    {
        return "Miau";
    }
}

$perro = new Perro();
$perro->nombre = "Toby";

$gato = new Gato();
$gato->nombre = "Uñitas";

echo $perro->nombre . ": " . $perro->hacerSonido() . "<br>";
echo $gato->nombre . ": " . $gato->hacerSonido() . "<br>";
