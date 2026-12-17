<?php

use VeiculosAuto\Carro;
use VeiculosAuto\Moto;

require_once "Interfaces/Gerenciavel.php";
require_once "Veiculos/Veiculo.php";
require_once "Veiculos/Carro.php";
require_once "Veiculos/Moto.php";

$carro = new Carro("Hyundai", "HB20", 2014, 50000.00, 4);

$moto = new Moto("Honda", "CG 160", 2025, 20000.00, 160);

echo "<h2>CONCESSIONÁRIA</h2>";

echo $carro->exibirDados();

echo "<hr>";

echo $moto->exibirDados();

echo "<hr>";

$carro->atualizarPreco(55000.00);

echo "<h3>Carro após atualização de preço</h3>";

echo $carro->exibirDados();

?>