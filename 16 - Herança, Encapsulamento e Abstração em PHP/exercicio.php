<?php
abstract class Veiculo0 {
    public string $marca;
    public string $modelo;

    abstract public function ligar();
}

class Carro0 extends Veiculo0 {
    public int $velocidade = 0;

    public function ligar() {
        echo "Ligando o motor do carro! <br>";
    }

    public function acelerar() {
            $this->velocidade += 10;
            echo "Velocidade: " . $this->velocidade . " km/h <br>";
        }
    }
$carro = new Carro0();
$carro->marca = "Hyundai";
$carro->modelo = "HB20s";
$carro->ligar();
$carro->acelerar();
$carro->acelerar();
?>