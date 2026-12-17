<?php

namespace VeiculosAuto;

class Carro extends Veiculos {

    public int $portas;

    public function __construct(
        string $marca,
        string $modelo,
        int $ano,
        float $preco,
        int $portas
    ) {

        parent::__construct("Carro", $marca, $modelo, $ano, $preco);

        $this->portas = $portas;
    }

    public function quantidadePortas(): int {
        return $this->portas;
    }

    public function calcularIPVA(): float {
        return $this->preco * 0.04;
    }

    public function exibirDados(): string {
        return parent::exibirDados() .
            "Portas: " . $this->portas . "<br>";
    }

}