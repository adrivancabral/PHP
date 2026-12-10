<?php
// Abstração - Consiste em representar características essenciais de algo, escondendo detalhes de implementação que não precisam ser conhecidos por quem utiliza o objeto.
abstract class Veiculo5 { // abstract indica que a classe é abstrata, não podemos criar o objeto diretamente nela. "$veiculo = new Veiculo1();" vai dar erro!
    public string $marca;
    abstract public function ligar();
}

class Carro5 extends Veiculo5 {
    public function ligar() {
        echo "Ligando o motor do carro!";
    }
}

class Moto5 extends Veiculo5 {
    public function ligar() {
        echo "Ligando o motor da moto!";
    }
}

$carro5 = new Carro5();
$moto5 = new Moto5();

$carro5->ligar();

echo "<br>";

$moto5->ligar();
?>