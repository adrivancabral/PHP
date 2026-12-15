<?php
require_once "veiculos\carros.php";
require_once "pessoas\motorista.php";

use \Veiculos\Carro;
use \Pessoas\Motorista;

$carro = new Carro();
$motorista = new Motorista();

echo $carro->ligar();
echo "<br>";
echo $motorista->dirigir();

?>