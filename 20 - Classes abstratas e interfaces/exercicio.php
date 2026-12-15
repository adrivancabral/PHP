<?php
abstract class Veiculo03 {
    public string $marca;
    public function __construct(string $marca) {
        $this->marca = $marca;
    }

    abstract public function mover(): string;
}

interface Abastecivel {
    public function abastecer(float $litros): void;
}

class Carro03 extends Veiculo03 implements Abastecivel {
    public function mover(): string {
        return "O carro está andando.";
    }

    public function abastecer(float $litros): void {
        echo "O carro foi abastecido com $litros litros.";
    }
}

class Moto03 extends Veiculo03 implements Abastecivel {
    public function mover(): string {
        return "A moto está acelerando.";
    }

    public function abastecer(float $litros): void {
        echo "A moto foi abastecida com $litros litros.";
    }
}

$carro = new Carro03("Hyundai");
$moto = new Moto03("Honda");

$carro->abastecer(45);
echo "<br>";
echo $carro->mover();
echo "<hr>";
$moto->abastecer(12);
echo "<br>";
echo $moto->mover();
?>