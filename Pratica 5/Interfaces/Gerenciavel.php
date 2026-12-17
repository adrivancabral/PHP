<?php

namespace Interfaces;

interface Gerenciavel {

    public function exibirDados(): string;

    public function atualizarPreco(float $preco): void;

}