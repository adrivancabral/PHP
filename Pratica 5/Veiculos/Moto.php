<?php

namespace VeiculosAuto;

class Moto extends Veiculos {

    public int $cilindradas;

    public function __construct(
        string $marca,
        string $modelo,
        int $ano,
        float $preco,
        int $cilindradas
    ) {

        parent::__construct("Moto", $marca, $modelo, $ano, $preco);

        $this->cilindradas = $cilindradas;
    }

    public function cilindradas(): int {
        return $this->cilindradas;
    }

    public function calcularIPVA(): float {
        return $this->preco * 0.02;
    }

    public function exibirDados(): string {
        return parent::exibirDados() .
            "Cilindradas: " . $this->cilindradas . " cc<br>";
    }

}