<?php

namespace VeiculosAuto;

use Interfaces\Gerenciavel;

abstract class Veiculos implements Gerenciavel {
    protected string $veiculo;
    protected string $marca;
    protected string $modelo;
    protected int $ano;
    protected float $preco;

    public function __construct(
        string $veiculo,
        string $marca,
        string $modelo,
        int $ano,
        float $preco
    ) {
        $this->veiculo = $veiculo;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->preco = $preco;
    }

    public function atualizarPreco(float $preco): void {
        $this->preco = $preco;
    }

    public function getMarca(): string {
        return $this->marca;
    }

    abstract public function calcularIPVA(): float;

    public function exibirDados(): string {
        return
            "Veículo: " . $this->veiculo . "<br>" .
            "Marca: " . $this->marca . "<br>" .
            "Modelo: " . $this->modelo . "<br>" .
            "Ano: " . $this->ano . "<br>" .
            "Preço: R$ " . number_format($this->preco, 2, ',', '.') . "<br>" .
            "IPVA: R$ " . number_format($this->calcularIPVA(), 2, ',', '.') . "<br>";
    }

}