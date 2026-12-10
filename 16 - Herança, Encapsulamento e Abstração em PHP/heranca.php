<?php
// Herança (extends) - Permite que uma classe herde atributos e métodos de outra classe.
class Veiculo {
    public string $marca;
    public string $modelo;

    public function buzinar() {
        echo "Buzinando...<br>";
    }
}

class Carro extends Veiculo { 
    public int $quantidadePortas;
}

$carro = new Carro();
$carro->marca = "Hyundai";
$carro->modelo = "HB20";
$carro->quantidadePortas = 4;

echo $carro->marca . "<br>";
echo $carro->modelo . "<br>";
echo $carro->quantidadePortas . "<br>";

$carro->buzinar();
?>