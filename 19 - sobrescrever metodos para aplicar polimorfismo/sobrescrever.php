<?php
//  Sobrescrever - Criar em uma classe filha, um método com o mesmo onome de um método herdado da classe pai, mas com um comportamento diferente.

//  classe principal 
class Veiculo00 {
    public function ligar(): void {
        echo "O veículo está ligando.<br>";
    }
}

//  Classe filha 
class Carro extends Veiculo00 {
    public function ligar(): void { // Sobrescrevendo o metodo 
        echo "O carro está ligando com a chave.<br>";
    } 
}

//  Classe filha 
class Moto extends Veiculo00 {
    public function ligar(): void {
        echo "A moto está ligando.<br>";
    }
}

//  Três implementações diferentes do metodo ligar()

//  Polimorfismo (muitas formas) - Diferentes objetos podem responder ao mesmo método de maneiras diferentes.
$carro = new Carro();
$moto = new Moto();

$carro->ligar();
$moto->ligar();
?>