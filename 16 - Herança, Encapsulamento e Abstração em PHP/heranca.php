<?php
// Herança (extends) - Permite que uma classe herde atributos e métodos de outra classe.
class Veiculo6 {
    public string $marca;
    public string $modelo;

    public function buzinar() {
        echo "Buzinando...<br>";
    }
}

class Carro15 extends Veiculo6 { 
    public int $quantidadePortas;
}

$carro = new Carro15();
$carro->marca = "Hyundai";
$carro->modelo = "HB20";
$carro->quantidadePortas = 4;

echo $carro->marca . "<br>";
echo $carro->modelo . "<br>";
echo $carro->quantidadePortas . "<br>";

$carro->buzinar();
?>