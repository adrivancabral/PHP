<?php
class Veiculo01 {
    public function ligar(): void {
        echo "Ligando veículo...<br>";
    }
}

class Carro01 extends Veiculo01 {
    public function ligar(): void {
        echo "Ligando carro...<br>";
    }
}

class Moto01 extends Veiculo01 {
    public function ligar(): void {
        echo "Ligando moto...<br>";
    }
}

function iniciarVeiculo(Veiculo01 $veiculo): void {
    $veiculo->ligar();
}

$carro = new Carro01();
$moto = new Moto01();

iniciarVeiculo($carro);
iniciarVeiculo($moto)
?> 