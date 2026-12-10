<?php
// _construct() - Método especial que é executado automaticamente quando criamos um objeto com new
class Veiculo1 {
    public string $marca;
    public string $modelo;
    public int $ano;

    public function __construct(string $marca, string $modelo, int $ano) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }
    public function mostrarDados() {
        echo "Marca: " . $this->marca . "<br>";
        echo "Modelo: " . $this->modelo . "<br>";
        echo "Ano: " . $this->ano . "<br>";
    }
}

$carro = new Veiculo1("Hyundai", "HB20", 2014);
$carro->mostrarDados();
?>