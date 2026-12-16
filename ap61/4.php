<?php

class Complex {
    public $real;
    public $imag;

    public function __construct($real, $imag) {
        $this->real = $real;
        $this->imag = $imag;
    }

    // Suma: (a + bi) + (c + di) = (a+c) + (b+d)i
    public function suma($otro) {
        return new Complex($this->real + $otro->real, $this->imag + $otro->imag);
    }

    // Diferencia (resta): (a + bi) - (c + di) = (a-c) + (b-d)i
    public function diferencia($otro) {
        return new Complex($this->real - $otro->real, $this->imag - $otro->imag);
    }

    // Producto: (a + bi)(c + di) = (ac - bd) + (ad + bc)i
    public function producto($otro) {
        $real = ($this->real * $otro->real) - ($this->imag * $otro->imag);
        $imag = ($this->real * $otro->imag) + ($this->imag * $otro->real);
        return new Complex($real, $imag);
    }

    // Formato: A + Bj
    public function formato() {
        return $this->real . " + " . $this->imag . "j";
    }
}

$resultadoSuma = "";
$resultadoDiferencia = "";
$resultadoProducto = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $c1 = new Complex((float)$_POST["r1"], (float)$_POST["i1"]);
    $c2 = new Complex((float)$_POST["r2"], (float)$_POST["i2"]);

    $resultadoSuma = $c1->suma($c2)->formato();
    $resultadoDiferencia = $c1->diferencia($c2)->formato();
    $resultadoProducto = $c1->producto($c2)->formato();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números Complejos</title>
</head>
<body>
    <form method="POST">
        <h3>Primer número complejo</h3>
        Real: <input type="number" step="any" name="r1" required>
        Imaginaria: <input type="number" step="any" name="i1" required>

        <h3>Segundo número complejo</h3>
        Real: <input type="number" step="any" name="r2" required>
        Imaginaria: <input type="number" step="any" name="i2" required>

        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h3>Resultados:</h3>
        <p>Suma: <?= $resultadoSuma ?></p>
        <p>Diferencia: <?= $resultadoDiferencia ?></p>
        <p>Producto: <?= $resultadoProducto ?></p>
    <?php endif; ?>
</body>
</html>