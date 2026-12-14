<?php

class CuentaBancaria
{
    private string $titular;
    private float $saldo;

    public function __construct(string $titular, float $saldoInicial = 0)
    {
        $this->titular = $titular;
        $this->saldo = max(0, $saldoInicial);
    }

    public function depositar(float $cantidad): void
    {
        if ($cantidad > 0) {
            $this->saldo += $cantidad;
        }
    }

    public function retirar(float $cantidad): bool
    {
        if ($cantidad > 0 && $cantidad <= $this->saldo) {
            $this->saldo -= $cantidad;
            return true;
        }
        return false;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// Ejemplo de uso
$cuenta = new CuentaBancaria("Ana López", 500);
$cuenta->depositar(200);
$cuenta->retirar(150);
echo "Saldo actual: " . $cuenta->getSaldo(); // 550