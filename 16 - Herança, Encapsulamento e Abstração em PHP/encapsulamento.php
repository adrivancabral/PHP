<?php
// Encapsulamento - Principio de proteger os dados de um objeto e controlar como eles podem ser acessados ou modificados.
class ContaBancaria {
    private float $saldo = 1000;
    
    public function consultarSaldo() {
        echo $this->saldo;
    }

    public function depositar(float $valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
        }
    }
}

$conta = new ContaBancaria();
$conta->depositar(500);
$conta->consultarSaldo();
?>