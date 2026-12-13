<?php
// Modificadores de visibilidade 

// Public - Permite acessar o atributo ou método de qualquer lugar
class Veiculo10 {
    public string $marca;
}
$carro = new Veiculo10();
$carro->marca = "Hyundai";
echo $carro->marca;
echo "<br>";

// Private - Permite ser modificado somente dentro da própia classe
class Veiculo2 {
    private int $ano = 2020;
    public function mostrarAno() {
        echo $this->ano;
    }
}
$carro2 = new Veiculo2();
$carro2->mostrarAno(); 

// Protected - Permite acesso dentro da própia classe e também nas classes que herdarem dela
class Veiculo3 {
    protected string $marca3 = "Hyundai";
}
class Carro3 extends Veiculo3 {
    public function mostrarMarca() {
        echo $this->marca3;
    }
}
$carro3 = new Carro3(); 
$carro3->mostrarMarca(); // A classe carro conseguiu acessar $marca3 porque herdou de vaículo
?>